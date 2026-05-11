<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    @include('layouts.partials.theme-head')
</head>
<body class="d-flex flex-column min-vh-100 sn-page-shell">
    @include('layouts.navigation')

    @isset($header)
        <header class="border-bottom sn-surface border-secondary-subtle" style="background: var(--sn-surface);" data-animate="reveal">
            <div class="container py-4">
                {{ $header }}
            </div>
        </header>
    @endisset

    <main class="py-4 flex-grow-1">
        <div class="container">
            @include('layouts.partials.flash')
            <div data-animate="reveal">
                {{ $slot }}
            </div>
        </div>
    </main>

    <footer class="border-top py-4 mt-auto small text-muted sn-glass" style="background: var(--sn-surface);">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} SafeNest — {{ __('AI-powered smart security commerce') }}</span>
            @include('layouts.partials.theme-toggle')
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
