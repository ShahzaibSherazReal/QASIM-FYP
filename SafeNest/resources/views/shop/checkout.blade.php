<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Checkout') }}</h1>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Shipping address') }}</h2>
                <form method="POST" action="{{ route('checkout.store') }}">
                    @csrf
                    <div class="row g-3 mb-1">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Full name') }}</label>
                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name', auth()->user()->name ?? '') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Email') }}</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email ?? '') }}" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Address line 1') }}</label>
                        <input type="text" name="line1" class="form-control" value="{{ old('line1') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Address line 2') }}</label>
                        <input type="text" name="line2" class="form-control" value="{{ old('line2') }}">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('City') }}</label>
                            <input type="text" name="city" class="form-control" value="{{ old('city') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Region / State') }}</label>
                            <input type="text" name="region" class="form-control" value="{{ old('region') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Postal code') }}</label>
                            <input type="text" name="postal_code" class="form-control" value="{{ old('postal_code') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('Country (ISO-2)') }}</label>
                            <input type="text" name="country" maxlength="2" class="form-control text-uppercase" value="{{ old('country', 'US') }}" required>
                        </div>
                    </div>
                    <hr class="my-4">
                    <h2 class="h6 mb-3">{{ __('Payment method') }}</h2>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay_card" value="card" @checked(old('payment_method', 'card') === 'card')>
                            <label class="form-check-label" for="pay_card">
                                {{ __('Card (simulated)') }}
                            </label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="radio" name="payment_method" id="pay_cod" value="cod" @checked(old('payment_method') === 'cod')>
                            <label class="form-check-label" for="pay_cod">
                                {{ __('Cash on Delivery (COD)') }}
                            </label>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-4" type="submit">{{ __('Place order (simulated)') }}</button>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sn-card p-4 mb-3">
                <h2 class="h6 mb-3">{{ __('Order summary') }}</h2>
                @foreach ($items as $line)
                    <div class="d-flex justify-content-between small mb-2">
                        <span>{{ $line->product->name }} × {{ $line->quantity }}</span>
                        <span>${{ number_format($line->product->price * $line->quantity, 2) }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between">
                    <span>{{ __('Subtotal') }}</span>
                    <span>${{ number_format($subtotal, 2) }}</span>
                </div>
                @if (!empty($coupon))
                    <div class="d-flex justify-content-between">
                        <span>{{ __('Coupon') }} <span class="badge text-bg-secondary">{{ $coupon->code }}</span></span>
                        <span class="text-success">- ${{ number_format($discount, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between fw-bold mt-2">
                        <span>{{ __('Subtotal after discount') }}</span>
                        <span>${{ number_format($subtotalAfterDiscount, 2) }}</span>
                    </div>
                @endif
            </div>
            <div class="alert alert-info small mb-0">
                {{ __('Payments are simulated for the FYP demo. Fraud logs and AI risk rows are generated on submit.') }}
            </div>
        </div>
    </div>
</x-app-layout>
