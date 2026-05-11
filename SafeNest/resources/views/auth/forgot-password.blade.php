<x-guest-layout>
    <h1 class="h5 mb-2">{{ __('Forgot password') }}</h1>
    <p class="small text-muted mb-3">{{ __('We will email a reset link if the account exists.') }}</p>
    @if (session('status'))
        <div class="alert alert-success small">{{ session('status') }}</div>
    @endif
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary w-100">{{ __('Email reset link') }}</button>
    </form>
</x-guest-layout>
