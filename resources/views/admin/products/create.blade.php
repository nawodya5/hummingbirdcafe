@extends('layouts.admin')

@section('title', 'New product · HummingBirdCafe Admin')
@section('page_title', 'New product')

@section('content')
    <x-page-header title="New product" subtitle="Add an item to the menu.">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i>Back to products
        </a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" data-ajax-form
            data-redirect="{{ route('admin.products.index') }}">
            @csrf
            <div class="card-body">
                @include('admin.products._form', ['prefix' => 'create', 'product' => null])
            </div>
            <div class="card-footer bg-transparent d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit">Save product</button>
                <a class="btn btn-light" href="{{ route('admin.products.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
