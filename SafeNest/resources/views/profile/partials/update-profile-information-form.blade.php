<section>
    <h2 class="h6 mb-3">{{ __('Profile information') }}</h2>
    @if (session('status') === 'profile-updated')
        <div class="alert alert-success small">{{ __('Saved.') }}</div>
    @endif
    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')
        <div class="mb-3">
            <label for="name" class="form-label">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
    </form>

    @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
        <div class="small text-warning mt-3">
            {{ __('Your email is unverified.') }}
        </div>
        <form class="mt-2" method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-link btn-sm p-0">{{ __('Resend verification email') }}</button>
        </form>
    @endif
</section>
