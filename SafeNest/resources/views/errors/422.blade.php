<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    @include('layouts.partials.theme-head')
</head>
<body class="d-flex align-items-center min-vh-100">
    <main class="container py-5">
        <section class="sn-card p-4 p-md-5 text-center mx-auto" style="max-width: 42rem;" data-animate="reveal">
            <p class="text-uppercase small mb-2 text-muted">Error 422</p>
            <h1 class="display-6 fw-bold">Request validation failed</h1>
            <p class="text-muted mb-4">Some values were invalid. Please review your input and submit again.</p>
            <a href="{{ url()->previous() }}" class="btn btn-primary">Review Form</a>
        </section>
    </main>
</body>
</html>
