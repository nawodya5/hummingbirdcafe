<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Administration · HummingBirdCafe')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400..700&family=Fraunces:opsz,wght@9..144,300..700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="admin-shell">
        <aside class="offcanvas-lg offcanvas-start admin-sidebar" tabindex="-1" id="adminSidebar"
            aria-labelledby="adminSidebarLabel">
            <div class="offcanvas-header">
                <h2 class="h5 mb-0 admin-brand" id="adminSidebarLabel">
                    <span class="admin-logo">H</span>
                    <span>HummingBird<span class="brand-mark">Cafe</span></span>
                </h2>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                    data-bs-target="#adminSidebar" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <nav class="admin-nav">
                    <span class="admin-nav-heading">Operations</span>
                    <a class="admin-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2"></i>Dashboard
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}"
                        href="{{ route('admin.bookings.index') }}">
                        <i class="bi bi-calendar2-check"></i>Bookings
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.floors.*') ? 'active' : '' }}"
                        href="{{ route('admin.floors.index') }}">
                        <i class="bi bi-map"></i>Floor &amp; Tables
                    </a>

                    <span class="admin-nav-heading">Menu</span>
                    <a class="admin-nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                        href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags"></i>Categories
                    </a>
                    <a class="admin-nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"
                        href="{{ route('admin.products.index') }}">
                        <i class="bi bi-cup-hot"></i>Products
                    </a>

                    <span class="admin-nav-heading">Coming soon</span>
                    <a class="admin-nav-link disabled" href="#" aria-disabled="true">
                        <i class="bi bi-receipt"></i>Orders<span class="admin-nav-badge">Soon</span>
                    </a>
                    <a class="admin-nav-link disabled" href="#" aria-disabled="true">
                        <i class="bi bi-box-seam"></i>Inventory<span class="admin-nav-badge">Soon</span>
                    </a>
                    <a class="admin-nav-link disabled" href="#" aria-disabled="true">
                        <i class="bi bi-tools"></i>Equipment<span class="admin-nav-badge">Soon</span>
                    </a>
                    <a class="admin-nav-link disabled" href="#" aria-disabled="true">
                        <i class="bi bi-people"></i>Customers<span class="admin-nav-badge">Soon</span>
                    </a>
                    <a class="admin-nav-link disabled" href="#" aria-disabled="true">
                        <i class="bi bi-gift"></i>Offers &amp; Loyalty<span class="admin-nav-badge">Soon</span>
                    </a>
                </nav>
                <div class="admin-sidebar-footer">
                    <a href="{{ route('home') }}" class="text-reset d-block mb-1">
                        <i class="bi bi-box-arrow-up-right me-1"></i>View cafe site
                    </a>
                    <span>HummingBirdCafe Sri Lanka</span>
                </div>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="icon-button d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open admin navigation">
                    <i class="bi bi-list"></i>
                </button>
                <div>
                    <div class="topbar-title">@yield('page_title', 'Administration')</div>
                    <div class="topbar-subtitle d-none d-sm-block">
                        <span class="admin-online-dot"></span>HummingBirdCafe · Sri Lanka
                    </div>
                </div>
                <div class="ms-auto d-flex align-items-center gap-2">
                    <div class="user-chip d-none d-md-inline-flex">
                        <span class="avatar">{{ str()->upper(str()->substr(auth()->user()->name, 0, 1)) }}</span>
                        <div>
                            <div class="user-name">{{ auth()->user()->name }}</div>
                            <div class="user-role">Administrator</div>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="icon-button" type="submit" aria-label="Sign out" title="Sign out">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                </div>
            </header>

            <main class="admin-content">
                @include('partials.flash')
                @yield('content')
            </main>
        </div>
    </div>

    <div class="modal fade" id="confirmActionModal" tabindex="-1" aria-labelledby="confirmActionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="h5 modal-title" id="confirmActionTitle">Please confirm</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0" id="confirmActionMessage">This action cannot be undone.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirmActionButton">Delete</button>
                </div>
            </div>
        </div>
    </div>

    <div id="toastContainer" class="toast-container position-fixed bottom-0 end-0 p-3"></div>
</body>
</html>
