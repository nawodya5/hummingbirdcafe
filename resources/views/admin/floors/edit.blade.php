@extends('layouts.admin')

@section('title', 'Edit '.$floor->name.' · HummingBirdCafe')
@section('page_title', $floor->name)

@section('content')
    <div class="page-header">
        <div>
            <a class="small text-muted d-inline-flex align-items-center gap-1 mb-2" href="{{ route('admin.floors.index') }}">
                <i class="bi bi-arrow-left" aria-hidden="true"></i> All floors
            </a>
            <h1 class="mb-1">{{ $floor->name }}</h1>
            <p>Drag tables to their real position. Positions are saved as percentages of the image.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="status-badge {{ $floor->is_active ? 'status-available' : 'status-unavailable' }}" id="floorActiveBadge">
                {{ $floor->is_active ? 'Active' : 'Inactive' }}
            </span>
            <span class="badge text-bg-light border d-none" id="unsavedBadge">Unsaved changes</span>
        </div>
    </div>

    <div id="floorEditor"
        data-layout="{{ $layout->toJson() }}"
        data-save-url="{{ route('admin.floors.layout', $floor) }}"
        data-image-url="{{ route('admin.floors.image', $floor) }}"
        data-version="{{ $floor->layout_version }}"
        data-floor-name="{{ $floor->name }}"
        data-has-image="{{ $floor->image_url ? 1 : 0 }}">
        <div class="editor-toolbar">
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="button" id="addTableButton">
                    <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add table
                </button>
                <label class="btn btn-light mb-0" for="floorImageInput">
                    <i class="bi bi-upload me-1" aria-hidden="true"></i>Upload floor plan
                </label>
                <input class="visually-hidden" type="file" id="floorImageInput" accept="image/jpeg,image/png,image/webp">
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-light" type="button" id="revertLayoutButton">Cancel changes</button>
                <button class="btn btn-primary" type="button" id="saveLayoutButton" disabled>Save layout</button>
            </div>
        </div>

        <div class="alert alert-danger d-none" id="floorEditorError" role="alert"></div>
        <div class="alert alert-success d-none" id="floorEditorSuccess" role="status"></div>

        <div class="editor-grid">
            <div class="editor-canvas-card">
                <div class="floor-stage-wrap">
                    <div class="floor-stage {{ $floor->image_url ? '' : 'floor-stage--empty' }}" id="floorStage"
                        style="--floor-ratio: {{ $floor->image_width ?: 16 }} / {{ $floor->image_height ?: 10 }};">
                        @if ($floor->image_url)
                            <img class="floor-stage__image" id="floorStageImage" src="{{ $floor->image_url }}"
                                alt="Floor plan for {{ $floor->name }}">
                        @else
                            <div class="floor-stage__empty" id="floorStageEmpty">
                                <i class="bi bi-map" aria-hidden="true"></i>
                                <span>Upload a floor plan to place tables.</span>
                            </div>
                        @endif
                        <div class="floor-stage__markers" id="floorMarkers"></div>
                    </div>
                </div>
                <p class="small text-muted mt-2 mb-0">
                    Drag a table to move it. Hold <kbd>Shift</kbd> while dragging to snap to 0.5%. With a table selected,
                    arrow keys move it by 0.5%.
                </p>
            </div>

            <aside class="editor-panel card">
                <div class="card-header">
                    <h2 class="h6 mb-0">Table properties</h2>
                </div>
                <div class="card-body">
                    <div class="text-muted small" id="markerPanelEmpty">
                        Select a table on the floor plan or add a new one.
                    </div>

                    <div id="markerPanel" class="d-none">
                        <div class="mb-3">
                            <label class="form-label" for="markerCode">Table code</label>
                            <input class="form-control" id="markerCode" type="text" maxlength="20" autocomplete="off">
                            <div class="invalid-feedback" id="markerCodeError"></div>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label" for="markerCapacity">Seats</label>
                                <input class="form-control" id="markerCapacity" type="number" min="1" max="30">
                                <div class="invalid-feedback" id="markerCapacityError"></div>
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="markerShape">Shape</label>
                                <select class="form-select" id="markerShape">
                                    <option value="round">Round</option>
                                    <option value="square">Square</option>
                                </select>
                            </div>
                        </div>
                        <div class="row g-2 mt-1">
                            <div class="col-6">
                                <label class="form-label" for="markerX">X %</label>
                                <input class="form-control" id="markerX" type="number" min="0" max="100" step="0.01">
                            </div>
                            <div class="col-6">
                                <label class="form-label" for="markerY">Y %</label>
                                <input class="form-control" id="markerY" type="number" min="0" max="100" step="0.01">
                            </div>
                        </div>
                        <div class="form-check form-switch mt-3">
                            <input class="form-check-input" type="checkbox" role="switch" id="markerActive">
                            <label class="form-check-label" for="markerActive">Available for customer bookings</label>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button class="btn btn-primary btn-sm" type="button" id="applyMarkerButton">Apply</button>
                            <button class="btn btn-light btn-sm" type="button" id="revertMarkerButton">Revert</button>
                            <button class="btn btn-outline-danger btn-sm ms-auto" type="button" id="deleteMarkerButton">Delete</button>
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-transparent small text-muted">
                    <div id="tableCountLabel">{{ $layout->count() }} {{ \Illuminate\Support\Str::plural('table', $layout->count()) }}</div>
                    <div id="saveStateLabel">Saved</div>
                </div>
            </aside>
        </div>
    </div>
@endsection
