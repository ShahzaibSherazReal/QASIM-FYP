<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    @include('layouts.partials.theme-head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js" integrity="sha384-Vl9h6s+UQqcfqFQ9xX0Xl9+9O3h2Hq7aXU1e5o6d9Uu4A0jG2ZV8o9nWm7YqQq2X" crossorigin="anonymous"></script>
</head>
<body class="sn-page-shell">
    <div class="d-flex">
        <aside class="border-end sn-glass" style="width: 280px; min-height: 100vh; background: var(--sn-surface);">
            <div class="p-3 border-bottom">
                <a href="{{ route('admin.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
                    <span class="fw-bold text-primary fs-5">SafeNest</span>
                    <span class="badge text-bg-secondary">Admin</span>
                </a>
            </div>
            <div class="p-3">
                <div class="small text-muted mb-2">{{ __('Management') }}</div>
                <div class="list-group list-group-flush">
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a>
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.products.*')) active @endif" href="{{ route('admin.products.index') }}">{{ __('Products') }}</a>
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.categories.*')) active @endif" href="{{ route('admin.categories.index') }}">{{ __('Categories') }}</a>
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.orders.*')) active @endif" href="{{ route('admin.orders.index') }}">{{ __('Orders') }}</a>
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.users.*')) active @endif" href="{{ route('admin.users.index') }}">{{ __('Users') }}</a>
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.support.*')) active @endif" href="{{ route('admin.support.chats') }}">{{ __('Support') }}</a>
                    <a class="list-group-item list-group-item-action @if(request()->routeIs('admin.analytics')) active @endif" href="{{ route('admin.analytics') }}">{{ __('Analytics') }}</a>
                </div>

                <div class="small text-muted mt-4 mb-2">{{ __('Reports') }}</div>
                <div class="d-grid gap-2">
                    <a class="btn btn-outline-secondary btn-sm" href="{{ route('admin.reports.orders.csv') }}">{{ __('Export orders CSV') }}</a>
                </div>
            </div>
        </aside>

        <div class="flex-grow-1">
            <header class="border-bottom sn-glass" style="background: var(--sn-surface);">
                <div class="container-fluid py-3 d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">@yield('page_title', __('Admin'))</div>
                        <div class="small text-muted">@yield('page_subtitle')</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @include('layouts.partials.theme-toggle')
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                {{ auth()->user()->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="{{ route('home') }}">{{ __('Storefront') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('Profile') }}</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item" type="submit">{{ __('Log out') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </header>

            <main class="p-4">
                <div class="container-fluid">
                    @include('layouts.partials.flash')
                    <div data-animate="reveal">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>

