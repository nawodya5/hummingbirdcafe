@extends('layouts.admin')

@section('title', 'Booking '.$booking->reference.' · HummingBirdCafe')
@section('page_title', 'Booking '.$booking->reference)

@section('content')
    @include('admin.bookings._content')
@endsection
