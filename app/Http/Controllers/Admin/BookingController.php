<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\Floor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $timezone = config('cafe.timezone');
        $date = (string) $request->query('date', now($timezone)->toDateString());
        $status = (string) $request->query('status');
        $search = trim((string) $request->query('search'));
        $floorId = $request->integer('floor_id');

        $bookings = Booking::query()
            ->with(['user', 'cafeTable.floor'])
            ->when($date !== '', fn ($query) => $query->whereDate('booking_date', $date))
            ->when($status !== '', fn ($query) => $query->where('status', $status))
            ->when($floorId > 0, fn ($query) => $query->whereHas('cafeTable', fn ($query) => $query->where('floor_id', $floorId)))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reference', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('starts_at')
            ->paginate(20)
            ->withQueryString();

        if ($request->ajax()) {
            return view('admin.bookings._table', compact('bookings'));
        }

        $floors = Floor::query()->orderBy('name')->get();

        return view('admin.bookings.index', compact('bookings', 'floors', 'date', 'status', 'search', 'floorId'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'cafeTable.floor']);

        $tables = CafeTable::query()
            ->with('floor')
            ->active()
            ->orderBy('floor_id')
            ->orderBy('code')
            ->get();

        if (request()->ajax()) {
            return view('admin.bookings._content', compact('booking', 'tables'));
        }

        return view('admin.bookings.show', compact('booking', 'tables'));
    }

    public function updateStatus(Request $request, Booking $booking): JsonResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,arrived,completed,cancelled,no_show'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $target = $validated['status'];
        $allowed = $this->allowedTransitions($booking->status);

        if (! in_array($target, $allowed, true)) {
            return response()->json([
                'success' => false,
                'message' => 'That status change is not allowed from '.$booking->statusLabel().'.',
            ], 422);
        }

        if ($target === 'confirmed') {
            $conflict = $this->conflict($booking);

            if ($conflict) {
                return response()->json([
                    'success' => false,
                    'message' => 'This table is already booked for an overlapping time.',
                ], 409);
            }
        }

        $booking->update([
            'status' => $target,
            'cancelled_at' => in_array($target, ['cancelled', 'no_show'], true) ? now(config('cafe.timezone')) : null,
            'cancelled_reason' => in_array($target, ['cancelled', 'no_show'], true)
                ? ($validated['reason'] ?? 'Updated by admin')
                : null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking marked '.str_replace('_', ' ', $target).'.',
            'data' => ['status' => $target],
        ]);
    }

    public function assignTable(Request $request, Booking $booking): JsonResponse
    {
        if (in_array($booking->status, [Booking::STATUS_COMPLETED, Booking::STATUS_CANCELLED, Booking::STATUS_NO_SHOW], true)) {
            return response()->json([
                'success' => false,
                'message' => 'A closed booking cannot be reassigned.',
            ], 422);
        }

        $validated = $request->validate([
            'cafe_table_id' => ['required', 'integer', 'exists:cafe_tables,id'],
        ]);

        $table = CafeTable::query()->with('floor')->findOrFail($validated['cafe_table_id']);

        if (! $table->is_active || ! $table->floor->is_active) {
            return response()->json(['success' => false, 'message' => 'That table is inactive.'], 422);
        }

        if ($table->capacity < $booking->guests) {
            return response()->json([
                'success' => false,
                'message' => 'That table seats '.$table->capacity.' guests, but the booking needs '.$booking->guests.'.',
            ], 422);
        }

        $conflict = DB::transaction(function () use ($booking, $table) {
            CafeTable::query()->lockForUpdate()->find($table->id);

            return Booking::query()
                ->where('cafe_table_id', $table->id)
                ->whereKeyNot($booking->id)
                ->active()
                ->overlapping(
                    $booking->starts_at->copy()->subMinutes((int) config('cafe.booking.buffer_minutes'))->toDateTimeString(),
                    $booking->ends_at->copy()->addMinutes((int) config('cafe.booking.buffer_minutes'))->toDateTimeString(),
                )
                ->exists();
        });

        if ($conflict) {
            return response()->json(['success' => false, 'message' => 'That table is already booked for this time.'], 409);
        }

        $booking->update(['cafe_table_id' => $table->id]);

        return response()->json([
            'success' => true,
            'message' => 'Booking moved to table '.$table->code.'.',
        ]);
    }

    private function allowedTransitions(string $current): array
    {
        return match ($current) {
            Booking::STATUS_PENDING => ['confirmed', 'cancelled', 'no_show'],
            Booking::STATUS_CONFIRMED => ['arrived', 'cancelled', 'no_show'],
            Booking::STATUS_ARRIVED => ['completed', 'cancelled'],
            default => [],
        };
    }

    private function conflict(Booking $booking): bool
    {
        return Booking::query()
            ->where('cafe_table_id', $booking->cafe_table_id)
            ->whereKeyNot($booking->id)
            ->active()
            ->overlapping(
                $booking->starts_at->copy()->subMinutes((int) config('cafe.booking.buffer_minutes'))->toDateTimeString(),
                $booking->ends_at->copy()->addMinutes((int) config('cafe.booking.buffer_minutes'))->toDateTimeString(),
            )
            ->exists();
    }
}
