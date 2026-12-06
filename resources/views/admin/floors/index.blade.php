@extends('layouts.admin')

@section('title', 'Floors & tables · HummingBirdCafe')
@section('page_title', 'Floors & tables')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="mb-1">Floors &amp; tables</h1>
            <p>Upload a floor plan and place the tables customers can book.</p>
        </div>
        <button class="btn btn-primary" type="button" data-bs-toggle="modal" data-bs-target="#floorCreateModal">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i>Add floor
        </button>
    </div>

    <div id="floorGrid" class="ajax-target" data-refresh-url="{{ route('admin.floors.index') }}">
        @include('admin.floors._grid')
    </div>

    <div class="modal fade" id="floorCreateModal" tabindex="-1" aria-labelledby="floorCreateTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.floors.store') }}" data-ajax-form
                    data-refresh-target="#floorGrid">
                    @csrf
                    <div class="modal-header">
                        <h2 class="h5 modal-title" id="floorCreateTitle">Add floor</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-error-summary alert alert-danger d-none" role="alert"></div>
                        <div class="mb-3">
                            <label class="form-label" for="floorName">Floor name</label>
                            <input class="form-control" id="floorName" name="name" type="text" maxlength="80" required>
                            <div class="invalid-feedback" data-error-for="name"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="floorDescription">Description <span class="text-muted">(optional)</span></label>
                            <input class="form-control" id="floorDescription" name="description" type="text" maxlength="255">
                            <div class="invalid-feedback" data-error-for="description"></div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="floorActive" name="is_active" value="1" checked>
                            <label class="form-check-label" for="floorActive">Active for customer bookings</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create floor</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="floorEditModal" tabindex="-1" aria-labelledby="floorEditTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form method="POST" action="" id="floorEditForm" data-ajax-form data-refresh-target="#floorGrid">
                    @csrf
                    @method('PATCH')
                    <div class="modal-header">
                        <h2 class="h5 modal-title" id="floorEditTitle">Edit floor</h2>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-error-summary alert alert-danger d-none" role="alert"></div>
                        <div class="mb-3">
                            <label class="form-label" for="floorEditName">Floor name</label>
                            <input class="form-control" id="floorEditName" name="name" type="text" maxlength="80" required>
                            <div class="invalid-feedback" data-error-for="name"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="floorEditDescription">Description <span class="text-muted">(optional)</span></label>
                            <input class="form-control" id="floorEditDescription" name="description" type="text" maxlength="255">
                            <div class="invalid-feedback" data-error-for="description"></div>
                        </div>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="floorEditActive" name="is_active" value="1">
                            <label class="form-check-label" for="floorEditActive">Active for customer bookings</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
