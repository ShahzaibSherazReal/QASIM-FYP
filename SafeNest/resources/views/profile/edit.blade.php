<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sn-card p-4 mb-4">
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="sn-card p-4">
                @include('profile.partials.update-password-form')
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sn-card p-4">
                <div class="mb-3">
                    <div class="fw-semibold">{{ __('Quick settings') }}</div>
                    <div class="small text-muted">{{ __('Manage delivery info and notifications.') }}</div>
                </div>
                <div class="d-grid gap-2 mb-4">
                    <a class="btn btn-outline-primary" href="{{ route('profile.addresses.index') }}">{{ __('Manage addresses') }}</a>
                    <a class="btn btn-outline-secondary" href="{{ route('profile.notifications.edit') }}">{{ __('Notification settings') }}</a>
                </div>
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
