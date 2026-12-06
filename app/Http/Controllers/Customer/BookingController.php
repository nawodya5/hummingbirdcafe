<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\Floor;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Request $request): View
    {
        $timezone = config('cafe.timezone');
        $date = (string) $request->query('date', now($timezone)->toDateString());
        $guests = max(1, (int) $request->query('guests', 2));
        $time = (string) $request->query('time', '');

        return view('customer.bookings.create', [
            'date' => $date,
            'time' => $time,
            'guests' => $guests,
            'slots' => $this->slotsFor($date),
            'maxGuests' => (int) config('cafe.booking.max_guests'),
            'maxDate' => now($timezone)->addDays((int) config('cafe.booking.advance_days'))->toDateString(),
        ]);
    }

    public function slots(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
        ]);

        $slots = $this->slotsFor($validated['date']);

        return response()->json([
            'success' => true,
            'slots' => $slots->map(fn (array $slot) => [
                'value' => $slot['value'],
                'label' => $slot['label'],
            ])->values(),
        ]);
    }

    public function tables(Request $request): View|RedirectResponse
    {
        $validated = $this->validateSearch($request);

        $availability = $this->availability(
            $validated['date'],
            $validated['time'],
            (int) $validated['guests'],
        );

        if ($availability['floors']->isEmpty()) {
            return redirect()->route('bookings.create')->withInput()->with(
                'error',
                'No tables are available for that time. Please try another date or time.',
            );
        }

        return view('customer.bookings.tables', [
            'date' => $validated['date'],
            'time' => $validated['time'],
            'guests' => (int) $validated['guests'],
            'startsAt' => $availability['starts_at'],
            'endsAt' => $availability['ends_at'],
            'floors' => $availability['floors'],
        ]);
    }

    public function review(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.config('cafe.booking.max_guests')],
            'cafe_table_id' => ['required', 'integer', 'exists:cafe_tables,id'],
        ]);

        $table = CafeTable::query()->with('floor')->findOrFail($validated['cafe_table_id']);
        $error = $this->tableProblem($table, $validated['date'], $validated['time'], (int) $validated['guests']);

        if ($error !== null) {
            return redirect()
                ->route('bookings.create', [
                    'date' => $validated['date'],
                    'time' => $validated['time'],
                    'guests' => $validated['guests'],
                ])
                ->with('error', $error);
        }

        $sessionDraft = [
            'date' => $validated['date'],
            'time' => $validated['time'],
            'guests' => (int) $validated['guests'],
            'cafe_table_id' => $table->id,
            'client_token' => (string) Str::uuid(),
            'created_at' => now()->timestamp,
        ];

        $request->session()->put('booking_draft', $sessionDraft);

        return redirect()->route('bookings.review.show');
    }

    public function reviewShow(Request $request): View|RedirectResponse
    {
        $draft = $request->session()->get('booking_draft');

        if (! is_array($draft)) {
            return redirect()->route('bookings.create');
        }

        $table = CafeTable::query()->with('floor')->find($draft['cafe_table_id']);

        if (! $table) {
            $request->session()->forget('booking_draft');

            return redirect()->route('bookings.create')->with('error', 'That table is no longer available.');
        }

        $startsAt = $this->parseStart($draft['date'], $draft['time']);
        $endsAt = $startsAt->copy()->addMinutes((int) config('cafe.booking.duration_minutes'));

        return view('customer.bookings.review', [
            'draft' => $draft,
            'table' => $table,
            'startsAt' => $startsAt,
            'endsAt' => $endsAt,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $draft = $request->session()->get('booking_draft');

        if (! is_array($draft)) {
            return redirect()->route('bookings.create')->with('error', 'Your booking session expired. Please start again.');
        }

        $existing = Booking::query()->where('client_token', $draft['client_token'])->first();

        if ($existing) {
            $request->session()->forget('booking_draft');

            return redirect()->route('bookings.show', $existing->reference);
        }

        $startsAt = $this->parseStart($draft['date'], $draft['time']);
        $endsAt = $startsAt->copy()->addMinutes((int) config('cafe.booking.duration_minutes'));

        $booking = DB::transaction(function () use ($request, $draft, $startsAt, $endsAt) {
            $table = CafeTable::query()->lockForUpdate()->with('floor')->findOrFail($draft['cafe_table_id']);

            if (! $table->is_active || ! $table->floor->is_active) {
                throw ValidationException::withMessages([
                    'cafe_table_id' => 'That table is no longer available.',
                ]);
            }

            if ((int) $draft['guests'] > $table->capacity) {
                throw ValidationException::withMessages([
                    'cafe_table_id' => 'That table seats '.$table->capacity.' guests. Choose a larger table.',
                ]);
            }

            if ($this->overlaps($table->id, $startsAt, $endsAt)) {
                throw ValidationException::withMessages([
                    'cafe_table_id' => 'That table was just booked. Please choose another table.',
                ]);
            }

            return Booking::create([
                'reference' => Booking::generateReference(),
                'user_id' => $request->user()->id,
                'cafe_table_id' => $table->id,
                'booking_date' => $draft['date'],
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'guests' => (int) $draft['guests'],
                'status' => Booking::STATUS_PENDING,
                'client_token' => $draft['client_token'],
            ]);
        });

        $request->session()->forget('booking_draft');

        return redirect()->route('bookings.show', ['booking' => $booking->reference, 'created' => 1]);
    }

    public function index(Request $request): View
    {
        $timezone = config('cafe.timezone');

        $base = Booking::query()
            ->with(['cafeTable.floor'])
            ->where('user_id', $request->user()->id)
            ->orderBy('starts_at');

        $upcoming = (clone $base)->where('ends_at', '>=', now($timezone))->get();
        $past = (clone $base)
            ->where('ends_at', '<', now($timezone))
            ->orderByDesc('starts_at')
            ->limit(20)
            ->get();

        return view('customer.bookings.index', compact('upcoming', 'past'));
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        $booking->load(['cafeTable.floor']);

        return view('customer.bookings.show', [
            'booking' => $booking,
            'created' => $request->boolean('created'),
        ]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse|JsonResponse
    {
        abort_unless($booking->user_id === $request->user()->id, 404);

        if (! $booking->isCancellable()) {
            $message = 'This booking can no longer be cancelled online. Please contact the cafe.';

            if ($this->wantsJson($request)) {
                return response()->json(['success' => false, 'message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $booking->update([
            'status' => Booking::STATUS_CANCELLED,
            'cancelled_at' => now(config('cafe.timezone')),
            'cancelled_reason' => 'Cancelled by customer',
        ]);

        if ($this->wantsJson($request)) {
            return response()->json([
                'success' => true,
                'message' => 'Your booking has been cancelled.',
                'data' => [
                    'status' => $booking->status,
                    'status_label' => $booking->statusLabel(),
                    'status_variant' => $booking->statusVariant(),
                ],
            ]);
        }

        return back()->with('success', 'Your booking has been cancelled.');
    }

    private function wantsJson(Request $request): bool
    {
        return $request->expectsJson() || $request->ajax();
    }

    private function validateSearch(Request $request): array
    {
        $timezone = config('cafe.timezone');
        $validated = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today', 'before_or_equal:'.now($timezone)->addDays((int) config('cafe.booking.advance_days'))->toDateString()],
            'time' => ['required', 'date_format:H:i'],
            'guests' => ['required', 'integer', 'min:1', 'max:'.config('cafe.booking.max_guests')],
        ]);

        $slots = $this->slotsFor($validated['date'])->pluck('value')->all();

        if (! in_array($validated['time'], $slots, true)) {
            throw ValidationException::withMessages([
                'time' => 'That time is not available. Choose one of the listed times.',
            ]);
        }

        return $validated;
    }

    private function slotsFor(string $date): Collection
    {
        $timezone = config('cafe.timezone');
        $duration = (int) config('cafe.booking.duration_minutes');
        $interval = (int) config('cafe.booking.slot_interval_minutes');

        try {
            $day = Carbon::createFromFormat('Y-m-d', $date, $timezone)->startOfDay();
        } catch (\Throwable) {
            return collect();
        }

        $opening = $day->copy()->setTimeFromTimeString((string) config('cafe.booking.opening_time'));
        $closing = $day->copy()->setTimeFromTimeString((string) config('cafe.booking.closing_time'));
        $earliest = now($timezone)->addMinutes(15);
        $slots = collect();

        for ($slot = $opening->copy(); $slot->copy()->addMinutes($duration)->lessThanOrEqualTo($closing); $slot->addMinutes($interval)) {
            if ($slot->lessThan($earliest)) {
                continue;
            }

            $slots->push([
                'value' => $slot->format('H:i'),
                'label' => $slot->format('g:i a'),
            ]);
        }

        return $slots;
    }

    private function availability(string $date, string $time, int $guests): array
    {
        $startsAt = $this->parseStart($date, $time);
        $endsAt = $startsAt->copy()->addMinutes((int) config('cafe.booking.duration_minutes'));
        $buffer = (int) config('cafe.booking.buffer_minutes');
        $queryStart = $startsAt->copy()->subMinutes($buffer);
        $queryEnd = $endsAt->copy()->addMinutes($buffer);

        $floors = Floor::query()
            ->active()
            ->with(['activeTables' => fn ($query) => $query->orderBy('code')])
            ->orderBy('name')
            ->get();

        $tableIds = $floors->flatMap(fn (Floor $floor) => $floor->activeTables->pluck('id'));

        $reserved = Booking::query()
            ->whereIn('cafe_table_id', $tableIds)
            ->active()
            ->overlapping($queryStart->toDateTimeString(), $queryEnd->toDateTimeString())
            ->pluck('cafe_table_id')
            ->flip();

        $floors = $floors
            ->map(function (Floor $floor) use ($reserved, $guests) {
                $tables = $floor->activeTables->map(function (CafeTable $table) use ($reserved, $guests) {
                    [$state, $reason] = $this->tableState($table, $reserved, $guests);

                    return [
                        'id' => $table->id,
                        'code' => $table->code,
                        'capacity' => $table->capacity,
                        'shape' => $table->shape,
                        'x_percent' => (float) $table->x_percent,
                        'y_percent' => (float) $table->y_percent,
                        'state' => $state,
                        'reason' => $reason,
                    ];
                });

                return [
                    'id' => $floor->id,
                    'name' => $floor->name,
                    'image_url' => $floor->image_url,
                    'image_width' => $floor->image_width,
                    'image_height' => $floor->image_height,
                    'tables' => $tables,
                ];
            })
            ->filter(fn (array $floor) => collect($floor['tables'])->contains(fn (array $table) => $table['state'] === 'available'))
            ->values();

        return [
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'floors' => $floors,
        ];
    }

    private function tableState(CafeTable $table, Collection $reserved, int $guests): array
    {
        if ($reserved->has($table->id)) {
            return ['reserved', 'Reserved for this time'];
        }

        if ($table->capacity < $guests) {
            return ['too_small', 'Seats '.$table->capacity.', needs '.$guests];
        }

        return ['available', null];
    }

    private function tableProblem(CafeTable $table, string $date, string $time, int $guests): ?string
    {
        if (! $table->is_active || ! $table->floor->is_active) {
            return 'That table is no longer available.';
        }

        if ($table->capacity < $guests) {
            return 'That table seats '.$table->capacity.' guests. Choose a larger table.';
        }

        $startsAt = $this->parseStart($date, $time);
        $endsAt = $startsAt->copy()->addMinutes((int) config('cafe.booking.duration_minutes'));

        if ($this->overlaps($table->id, $startsAt, $endsAt)) {
            return 'That table is already booked for this time. Choose another table.';
        }

        return null;
    }

    private function overlaps(int $tableId, Carbon $startsAt, Carbon $endsAt): bool
    {
        $buffer = (int) config('cafe.booking.buffer_minutes');

        return Booking::query()
            ->where('cafe_table_id', $tableId)
            ->active()
            ->overlapping(
                $startsAt->copy()->subMinutes($buffer)->toDateTimeString(),
                $endsAt->copy()->addMinutes($buffer)->toDateTimeString(),
            )
            ->exists();
    }

    private function parseStart(string $date, string $time): Carbon
    {
        return Carbon::createFromFormat('Y-m-d H:i', $date.' '.$time, config('cafe.timezone'));
    }
}
