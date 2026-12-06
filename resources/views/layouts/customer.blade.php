<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HummingBirdCafe Sri Lanka')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400..700&family=Fraunces:opsz,wght@9..144,300..700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg site-navbar sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-tile">H</span>
                <span>HummingBird<span class="brand-mark">Cafe</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation"
                aria-controls="siteNavigation" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="siteNavigation">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}" href="{{ route('menu.index') }}">Menu</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('bookings.create') || request()->routeIs('bookings.tables') || request()->routeIs('bookings.review*') ? 'active' : '' }}"
                            href="{{ route('bookings.create') }}">Book a table</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bookings.index') || request()->routeIs('bookings.show') ? 'active' : '' }}"
                                href="{{ route('bookings.index') }}">My bookings</a>
                        </li>
                    @endauth
                </ul>
                <div class="d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0">
                    @auth
                        @if (auth()->user()->is_admin)
                            <a class="btn btn-outline-primary btn-sm" href="{{ route('admin.dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Admin
                            </a>
                        @endif
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm dropdown-toggle d-inline-flex align-items-center gap-2"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="user-chip p-1 pe-2 bg-transparent">
                                    <span class="avatar">{{ str()->upper(str()->substr(auth()->user()->name, 0, 1)) }}</span>
                                    <span class="d-none d-sm-inline">{{ auth()->user()->name }}</span>
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->email }}</span></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">
                                            <i class="bi bi-box-arrow-right me-2"></i>Sign out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a class="btn btn-light btn-sm" href="{{ route('login') }}">Sign in</a>
                        <a class="btn btn-primary btn-sm" href="{{ route('register') }}">Create account</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        <div class="container mt-3">
            @include('partials.flash')
        </div>
        @yield('content')
    </main>

    <footer class="site-footer mt-5 py-4">
        <div class="container">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="fw-bold d-flex align-items-center gap-2">
                        <span class="brand-tile">H</span>
                        <span>HummingBirdCafe</span>
                    </div>
                    <div class="small mt-1">Sri Lanka</div>
                </div>
                <div class="col-md-6 text-md-end small">
                    <a class="me-3" href="{{ route('home') }}">Home</a>
                    <a href="{{ route('menu.index') }}">Menu</a>
                </div>
            </div>
        </div>
    </footer>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>
</body>
</html>
