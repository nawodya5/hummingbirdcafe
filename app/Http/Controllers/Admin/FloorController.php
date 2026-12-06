<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\CafeTable;
use App\Models\Floor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FloorController extends Controller
{
    public function index(Request $request): View
    {
        $floors = Floor::query()
            ->withCount('tables')
            ->orderBy('name')
            ->get();

        if ($request->ajax()) {
            return view('admin.floors._grid', compact('floors'));
        }

        return view('admin.floors.index', compact('floors'));
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $this->validateFloor($request);

        Floor::create($validated);

        if ($this->wantsJson($request)) {
            return response()->json(['success' => true, 'message' => 'Floor created successfully.']);
        }

        return redirect()->route('admin.floors.index')->with('success', 'Floor created successfully.');
    }

    public function update(Request $request, Floor $floor): JsonResponse|RedirectResponse
    {
        $validated = $this->validateFloor($request, $floor);

        $floor->update($validated);

        if ($this->wantsJson($request)) {
            return response()->json(['success' => true, 'message' => 'Floor updated successfully.']);
        }

        return redirect()->route('admin.floors.index')->with('success', 'Floor updated successfully.');
    }

    public function destroy(Request $request, Floor $floor): JsonResponse|RedirectResponse
    {
        if ($floor->tables()->exists()) {
            return $this->failure($request, 'Remove the tables from this floor before deleting it.', 422);
        }

        if ($floor->image_path) {
            Storage::disk('public')->delete($floor->image_path);
        }

        $floor->delete();

        return $this->success($request, 'Floor deleted.');
    }

    public function toggle(Floor $floor): JsonResponse
    {
        $floor->update(['is_active' => ! $floor->is_active]);

        return response()->json([
            'success' => true,
            'message' => $floor->is_active ? 'Floor activated.' : 'Floor deactivated.',
        ]);
    }

    public function edit(Floor $floor): View
    {
        $floor->load(['tables' => fn ($query) => $query->orderBy('code')]);

        $layout = $floor->tables->map(fn (CafeTable $table) => [
            'id' => $table->id,
            'code' => $table->code,
            'capacity' => $table->capacity,
            'shape' => $table->shape,
            'x_percent' => (float) $table->x_percent,
            'y_percent' => (float) $table->y_percent,
            'is_active' => $table->is_active,
        ])->values();

        return view('admin.floors.edit', compact('floor', 'layout'));
    }

    public function uploadImage(Request $request, Floor $floor): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $file = $request->file('image');
        [$width, $height] = @getimagesize($file->getRealPath()) ?: [null, null];

        if ($floor->image_path) {
            Storage::disk('public')->delete($floor->image_path);
        }

        $path = $file->store('floors/'.$floor->id, 'public');

        $floor->update([
            'image_path' => $path,
            'image_width' => $width,
            'image_height' => $height,
            'layout_version' => $floor->layout_version + 1,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Floor plan uploaded.',
            'data' => [
                'url' => Storage::disk('public')->url($path),
                'width' => $width,
                'height' => $height,
                'layout_version' => $floor->layout_version,
            ],
        ]);
    }

    public function saveLayout(Request $request, Floor $floor): JsonResponse
    {
        $payload = $request->validate([
            'layout_version' => ['required', 'integer', 'min:1'],
            'tables' => ['present', 'array', 'max:200'],
            'tables.*.id' => ['nullable', 'integer'],
            'tables.*.code' => ['required', 'string', 'max:20'],
            'tables.*.capacity' => ['required', 'integer', 'min:1', 'max:30'],
            'tables.*.shape' => ['required', 'in:round,square'],
            'tables.*.x_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'tables.*.y_percent' => ['required', 'numeric', 'min:0', 'max:100'],
            'tables.*.is_active' => ['required', 'boolean'],
            'deleted_table_ids' => ['present', 'array'],
            'deleted_table_ids.*' => ['integer'],
        ]);

        $codes = collect($payload['tables'])->pluck('code')->map(fn ($code) => mb_strtolower($code));

        if ($codes->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'tables' => 'Table codes must be unique on this floor.',
            ]);
        }

        $deletedIds = collect($payload['deleted_table_ids'])->filter()->values();

        if ($deletedIds->isNotEmpty()) {
            $hasFutureBookings = Booking::query()
                ->whereIn('cafe_table_id', $deletedIds)
                ->active()
                ->where('starts_at', '>', now(config('cafe.timezone')))
                ->exists();

            if ($hasFutureBookings) {
                throw ValidationException::withMessages([
                    'tables' => 'A table you removed has future bookings. Cancel or move those bookings first.',
                ]);
            }

            $ownedIds = $floor->tables()->whereIn('id', $deletedIds)->pluck('id');

            if ($ownedIds->count() !== $deletedIds->count()) {
                throw ValidationException::withMessages([
                    'tables' => 'One of the removed tables does not belong to this floor.',
                ]);
            }
        }

        DB::transaction(function () use ($floor, $payload, $deletedIds) {
            $lockedFloor = Floor::query()->lockForUpdate()->findOrFail($floor->id);

            if ($lockedFloor->layout_version !== (int) $payload['layout_version']) {
                throw ValidationException::withMessages([
                    'layout' => 'This floor was changed by another session. Reload the latest layout and try again.',
                ]);
            }

            if ($deletedIds->isNotEmpty()) {
                $lockedFloor->tables()->whereIn('id', $deletedIds)->delete();
            }

            $keptIds = [];

            foreach ($payload['tables'] as $row) {
                $attributes = [
                    'code' => $row['code'],
                    'capacity' => $row['capacity'],
                    'shape' => $row['shape'],
                    'x_percent' => round((float) $row['x_percent'], 2),
                    'y_percent' => round((float) $row['y_percent'], 2),
                    'is_active' => (bool) $row['is_active'],
                ];

                if (! empty($row['id'])) {
                    $table = $lockedFloor->tables()->findOrFail($row['id']);
                    $table->update($attributes);
                    $keptIds[] = $table->id;

                    continue;
                }

                $table = $lockedFloor->tables()->create($attributes);
                $keptIds[] = $table->id;
            }

            $lockedFloor->increment('layout_version');
        });

        $floor->refresh()->load(['tables' => fn ($query) => $query->orderBy('code')]);

        return response()->json([
            'success' => true,
            'message' => 'Layout saved.',
            'data' => [
                'layout_version' => $floor->layout_version,
                'tables' => $floor->tables->map(fn (CafeTable $table) => [
                    'id' => $table->id,
                    'code' => $table->code,
                    'capacity' => $table->capacity,
                    'shape' => $table->shape,
                    'x_percent' => (float) $table->x_percent,
                    'y_percent' => (float) $table->y_percent,
                    'is_active' => $table->is_active,
                ])->values(),
            ],
        ]);
    }

    private function validateFloor(Request $request, ?Floor $floor = null): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'description' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        $duplicate = Floor::query()
            ->where('name', $validated['name'])
            ->when($floor, fn ($query) => $query->whereKeyNot($floor->id))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages(['name' => 'A floor with this name already exists.']);
        }

        return $validated;
    }

    private function wantsJson(Request $request): bool
    {
        return $request->expectsJson() || $request->ajax();
    }

    private function success(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($this->wantsJson($request)) {
            return response()->json(['success' => true, 'message' => $message]);
        }

        return redirect()->route('admin.floors.index')->with('success', $message);
    }

    private function failure(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($this->wantsJson($request)) {
            return response()->json(['success' => false, 'message' => $message], $status);
        }

        return back()->with('error', $message);
    }
}
