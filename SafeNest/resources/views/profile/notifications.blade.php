<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Notification settings') }}</h1>
    </x-slot>

    <div class="sn-card p-4">
        <form method="POST" action="{{ route('profile.notifications.update') }}">
            @csrf
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="order_updates" value="1" id="order_updates" @checked(old('order_updates', $settings['order_updates'] ?? false))>
                <label class="form-check-label" for="order_updates">{{ __('Order updates (status, delivery, invoices)') }}</label>
            </div>
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="security_advisories" value="1" id="security_advisories" @checked(old('security_advisories', $settings['security_advisories'] ?? false))>
                <label class="form-check-label" for="security_advisories">{{ __('Security advisories') }}</label>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="promotions" value="1" id="promotions" @checked(old('promotions', $settings['promotions'] ?? false))>
                <label class="form-check-label" for="promotions">{{ __('Promotions and recommendations') }}</label>
            </div>
            <button class="btn btn-primary" type="submit">{{ __('Save settings') }}</button>
        </form>
    </div>
</x-app-layout>

