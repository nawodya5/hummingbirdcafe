@if ($floors->isEmpty())
    <div class="card">
        <div class="empty-state">
            <div class="empty-state-icon"><i class="bi bi-map" aria-hidden="true"></i></div>
            <h2 class="h6">No floors yet</h2>
            <p class="mb-3">Add your first floor, then upload a floor plan and place the tables.</p>
            <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#floorCreateModal">
                Add floor
            </button>
        </div>
    </div>
@else
    <div class="row g-3">
        @foreach ($floors as $floor)
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 floor-card">
                    <div class="floor-card__media">
                        @if ($floor->image_url)
                            <img src="{{ $floor->image_url }}" alt="Floor plan for {{ $floor->name }}">
                        @else
                            <div class="floor-card__placeholder">
                                <i class="bi bi-image" aria-hidden="true"></i>
                                <span>No floor plan</span>
                            </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <h2 class="h5 mb-1">{{ $floor->name }}</h2>
                                <div class="small text-muted">{{ $floor->tables_count }} {{ \Illuminate\Support\Str::plural('table', $floor->tables_count) }}</div>
                            </div>
                            <span class="status-badge {{ $floor->is_active ? 'status-available' : 'status-unavailable' }}">
                                {{ $floor->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent d-flex flex-wrap gap-2">
                        <a class="btn btn-primary btn-sm" href="{{ route('admin.floors.edit', $floor) }}">
                            <i class="bi bi-pencil-square me-1" aria-hidden="true"></i>Edit layout
                        </a>
                        <button class="btn btn-light btn-sm" type="button" data-floor-edit
                            data-update-url="{{ route('admin.floors.update', $floor) }}"
                            data-name="{{ $floor->name }}" data-description="{{ $floor->description }}"
                            data-active="{{ $floor->is_active ? 1 : 0 }}">
                            Edit details
                        </button>
                        <button class="btn btn-light btn-sm" type="button"
                            data-toggle-url="{{ route('admin.floors.toggle', $floor) }}"
                            data-toggle-message="{{ $floor->is_active ? 'Deactivate' : 'Activate' }} {{ $floor->name }}">
                            {{ $floor->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                        <button class="btn btn-outline-danger btn-sm ms-auto" type="button" data-confirm-delete
                            data-delete-url="{{ route('admin.floors.destroy', $floor) }}"
                            data-confirm-message="Delete {{ $floor->name }}? This cannot be undone."
                            data-refresh-target="#floorGrid">
                            <i class="bi bi-trash3" aria-hidden="true"></i><span class="visually-hidden">Delete {{ $floor->name }}</span>
                        </button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
