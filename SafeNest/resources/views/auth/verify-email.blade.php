<x-guest-layout>
    <h1 class="h5 mb-2">{{ __('Verify your email') }}</h1>
    <p class="small text-muted mb-3">{{ __('Thanks for signing up! Before getting started, please verify your email by clicking the link we emailed.') }}</p>
    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success small">{{ __('A new verification link has been sent.') }}</div>
    @endif
    <div class="d-flex flex-column gap-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-100">{{ __('Resend email') }}</button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100">{{ __('Log out') }}</button>
        </form>
    </div>
</x-guest-layout>
