<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Shopping cart') }}</h1>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="sn-card p-0 overflow-hidden">
                @forelse ($items as $line)
                    <div class="p-4 border-bottom border-secondary-subtle d-flex flex-wrap gap-3 justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold"><a class="text-decoration-none" href="{{ route('shop.show', $line->product) }}">{{ $line->product->name }}</a></div>
                            <div class="small text-muted">{{ $line->product->category->name }}</div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <form method="POST" action="{{ route('cart.update', $line) }}" class="d-flex align-items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label class="small mb-0">{{ __('Qty') }}</label>
                                <input type="number" name="quantity" value="{{ $line->quantity }}" min="1" max="{{ $line->product->stock }}" class="form-control form-control-sm" style="width: 4.5rem;">
                                <button class="btn btn-sm btn-outline-secondary" type="submit">{{ __('Update') }}</button>
                            </form>
                            <form method="POST" action="{{ route('cart.destroy', $line) }}" onsubmit="return confirm('{{ __('Remove this item?') }}');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('Remove') }}</button>
                            </form>
                        </div>
                        <div class="fw-bold">${{ number_format($line->product->price * $line->quantity, 2) }}</div>
                    </div>
                @empty
                    <div class="p-5 text-center text-muted">
                        {{ __('Your cart is empty.') }}
                        <div class="mt-3"><a class="btn btn-primary" href="{{ route('shop.index') }}">{{ __('Continue shopping') }}</a></div>
                    </div>
                @endforelse
            </div>
        </div>
        <div class="col-lg-4">
            <div class="sn-card p-4">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">{{ __('Subtotal') }}</span>
                    <span class="fw-bold">${{ number_format($subtotal, 2) }}</span>
                </div>
                @if (!empty($coupon))
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ __('Coupon') }} <span class="badge text-bg-secondary">{{ $coupon->code }}</span></span>
                        <span class="fw-semibold text-success">- ${{ number_format($discount, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">{{ __('Total') }}</span>
                        <span class="fw-bold">${{ number_format($totalAfterDiscount, 2) }}</span>
                    </div>
                    <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-outline-secondary w-100" type="submit">{{ __('Remove coupon') }}</button>
                    </form>
                @else
                    @if ($items->isNotEmpty())
                        <form method="POST" action="{{ route('cart.coupon.apply') }}" class="mt-2">
                            @csrf
                            <label class="form-label small">{{ __('Coupon code') }}</label>
                            <div class="input-group">
                                <input name="code" class="form-control" placeholder="SAVE10" value="{{ old('code') }}">
                                <button class="btn btn-outline-primary" type="submit">{{ __('Apply') }}</button>
                            </div>
                        </form>
                    @endif
                @endif
                <p class="small text-muted mt-3">{{ __('Tax & shipping calculated at checkout.') }}</p>
                @if ($items->isNotEmpty())
                    <a class="btn btn-primary w-100" href="{{ route('checkout.create') }}">{{ __('Checkout') }}</a>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
