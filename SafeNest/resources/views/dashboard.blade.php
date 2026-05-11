<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Customer dashboard') }}</h1>
    </x-slot>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="sn-card p-4 h-100">
                <div class="text-muted small">{{ __('Cart items') }}</div>
                <div class="display-6 fw-bold">{{ $cartCount }}</div>
                <a class="btn btn-sm btn-outline-primary mt-3" href="{{ route('cart.index') }}">{{ __('View cart') }}</a>
            </div>
        </div>
        <div class="col-md-8">
            <div class="sn-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">{{ __('Recent orders') }}</h2>
                    <a class="small" href="{{ route('orders.index') }}">{{ __('All orders') }}</a>
                </div>
                @forelse ($recentOrders as $order)
                    <div class="d-flex justify-content-between border-bottom border-secondary-subtle py-2">
                        <div>
                            <div class="sn-mono small">{{ $order->reference }}</div>
                            <div class="text-muted small">{{ $order->placed_at?->diffForHumans() }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-semibold">${{ number_format($order->total, 2) }}</div>
                            <a class="small" href="{{ route('orders.show', $order) }}">{{ __('Details') }}</a>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">{{ __('No orders yet — explore the shop to get started.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>
