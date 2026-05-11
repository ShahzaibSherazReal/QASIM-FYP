<x-guest-layout>
    <h1 class="h4 mb-3">{{ __('Log in') }}</h1>
    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label for="login" class="form-label">{{ __('Email or Username') }}</label>
            <input id="login" type="text" name="login" value="{{ old('login') }}" class="form-control @error('login') is-invalid @enderror" required autofocus autocomplete="username">
            @error('login')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">{{ __('Password') }}</label>
            <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="captcha_answer" class="form-label">{{ __('CAPTCHA') }}: {{ $captcha['question'] ?? '2 + 2 = ?' }}</label>
            <input id="captcha_answer" type="text" name="captcha_answer" class="form-control @error('captcha_answer') is-invalid @enderror" required autocomplete="off">
            @error('captcha_answer')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">{{ __('Remember me') }}</label>
        </div>
        <div class="d-flex justify-content-between align-items-center">
            @if (Route::has('password.request'))
                <a class="small" href="{{ route('password.request') }}">{{ __('Forgot password?') }}</a>
            @endif
            <button type="submit" class="btn btn-primary">{{ __('Log in') }}</button>
        </div>
        <p class="small text-muted mt-4 mb-0">
            {{ __('Admin login: admin (or Admin) / password: admin123') }}
        </p>
    </form>
</x-guest-layout>
