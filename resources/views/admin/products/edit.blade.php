@extends('layouts.admin')

@section('title', 'Edit '.$product->name.' · HummingBirdCafe Admin')
@section('page_title', 'Edit product')

@section('content')
    <x-page-header title="Edit product" subtitle="Update details, pricing and availability.">
        <a href="{{ route('admin.products.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i>Back to products
        </a>
    </x-page-header>

    <div class="card">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data"
            data-ajax-form data-redirect="{{ route('admin.products.index') }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                @include('admin.products._form', ['prefix' => 'edit', 'product' => $product])
            </div>
            <div class="card-footer bg-transparent d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit">Save changes</button>
                <a class="btn btn-light" href="{{ route('admin.products.index') }}">Cancel</a>
            </div>
        </form>
    </div>
@endsection
