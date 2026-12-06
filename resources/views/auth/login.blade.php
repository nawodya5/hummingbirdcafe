@extends('layouts.auth')

@section('title', 'Sign in · HummingBirdCafe')

@section('content')
    <div class="card auth-card">
        <div class="card-body p-4 p-sm-5">
            <p class="section-title mb-2">Welcome back</p>
            <h1 class="h3 mb-1">Sign in</h1>
            <p class="text-muted small mb-4">Access your bookings and cafe account.</p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label" for="email">Email address</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" autocomplete="current-password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label small" for="remember">Remember me</label>
                </div>

                <button class="btn btn-primary w-100" type="submit">Sign in</button>
            </form>

            <p class="text-center small text-muted mt-4 mb-0">
                New to HummingBirdCafe? <a href="{{ route('register') }}">Create an account</a>
            </p>
        </div>
    </div>
@endsection
