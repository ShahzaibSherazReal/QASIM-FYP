<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    @include('layouts.partials.theme-head')
</head>
<body class="d-flex flex-column min-vh-100 sn-page-shell">
    @include('layouts.navigation')
    <main class="flex-grow-1 py-4">
        <div class="container" data-animate="reveal">
            @include('layouts.partials.flash')
            @yield('content')
        </div>
    </main>
    <footer class="border-top py-4 mt-auto small text-muted sn-glass">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} SafeNest</span>
            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('orders.track') }}" class="text-decoration-none small">{{ __('Track Order') }}</a>
                @include('layouts.partials.theme-toggle')
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
