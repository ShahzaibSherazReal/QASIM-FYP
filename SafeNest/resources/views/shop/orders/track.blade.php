@extends('layouts.storefront')

@section('title', __('Track Your Order — SafeNest'))

@section('content')
    <section class="sn-card sn-glass p-4 p-md-5 mb-4" data-animate="reveal">
        <h1 class="h3 mb-2">{{ __('Track Your Order') }}</h1>
        <p class="text-muted mb-4">{{ __('Enter your order reference number to check current status.') }}</p>

        <form method="POST" action="{{ route('orders.track.search') }}" class="row g-3">
            @csrf
            <div class="col-md-10">
                <label for="reference" class="form-label">{{ __('Order Reference') }}</label>
                <input id="reference" name="reference" value="{{ old('reference') }}" class="form-control @error('reference') is-invalid @enderror" placeholder="SN-XXXXXXXXXX" required>
                @error('reference')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2 d-grid align-items-end">
                <button class="btn btn-primary" type="submit">{{ __('Track') }}</button>
            </div>
        </form>
    </section>

    @if ($order)
        <section class="row g-4" data-animate="reveal">
            <div class="col-lg-7">
                <div class="sn-card p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <div class="small text-muted">{{ __('Order Reference') }}</div>
                            <div class="sn-mono fw-semibold">{{ $order->reference }}</div>
                        </div>
                        <span class="badge text-bg-primary text-uppercase">{{ $order->status }}</span>
                    </div>

                    @php
                        $steps = [
                            'pending' => __('Pending'),
                            'processing' => __('Processing'),
                            'shipped' => __('Shipped'),
                            'delivered' => __('Delivered'),
                        ];
                        $status = $order->status;
                        $orderIndex = array_search($status, array_keys($steps), true);
                    @endphp

                    <ol class="list-group list-group-numbered">
                        @foreach ($steps as $key => $label)
                            @php
                                $idx = array_search($key, array_keys($steps), true);
                                $done = $orderIndex !== false && $idx !== false && $idx <= $orderIndex;
                            @endphp
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <span>{{ $label }}</span>
                                <span class="badge {{ $done ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $done ? __('Done') : __('Pending') }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="sn-card p-4 mb-3">
                    <h2 class="h6 mb-2">{{ __('Summary') }}</h2>
                    <div class="small text-muted mb-1">{{ __('Placed') }}: {{ optional($order->placed_at)->format('d M Y, h:i A') ?? __('N/A') }}</div>
                    <div class="small text-muted mb-1">{{ __('Items') }}: {{ $order->items->count() }}</div>
                    <div class="small text-muted">{{ __('Total') }}: ${{ number_format($order->total, 2) }}</div>
                </div>

                @if ($order->payment)
                    <div class="sn-card p-4">
                        <h2 class="h6 mb-2">{{ __('Payment') }}</h2>
                        <div class="small text-muted">{{ __('Method') }}: {{ $order->payment->method }}</div>
                        <div class="small text-muted">{{ __('Status') }}: {{ $order->payment->status }}</div>
                    </div>
                @endif
            </div>
        </section>
    @elseif ($searched)
        <section class="sn-card p-4 text-muted" data-animate="reveal">
            {{ __('No matching order found.') }}
        </section>
    @endif
@endsection
