<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    @include('layouts.partials.theme-head')
</head>
<body class="min-vh-100 d-flex flex-column">
    <div class="flex-grow-1 d-flex align-items-center py-5 sn-hero">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7 col-lg-5">
                    <div class="sn-card p-4 p-md-5">
                        <div class="text-center mb-4">
                            <a href="{{ route('home') }}" class="text-decoration-none">
                                <span class="fs-3 fw-bold text-primary">SafeNest</span>
                                <div class="small text-muted">{{ __('Smart Home Security') }}</div>
                            </a>
                        </div>
                        <div class="d-flex justify-content-end mb-3">
                            @include('layouts.partials.theme-toggle')
                        </div>
                        @include('layouts.partials.flash')
                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
