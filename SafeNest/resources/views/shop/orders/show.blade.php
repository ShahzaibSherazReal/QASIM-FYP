<x-app-layout>
    <x-slot name="header">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h1 class="h4 mb-0 sn-mono">{{ $order->reference }}</h1>
            <div class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('orders.invoice', $order) }}">{{ __('Download invoice') }}</a>
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('orders.index') }}">{{ __('Back') }}</a>
            </div>
        </div>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Items') }}</h2>
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Product') }}</th>
                                <th>{{ __('Qty') }}</th>
                                <th class="text-end">{{ __('Line') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td class="text-end">${{ number_format($item->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Tracking') }}</h2>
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
                        <li class="list-group-item d-flex justify-content-between align-items-start">
                            <div class="ms-2 me-auto">
                                <div class="fw-semibold">{{ $label }}</div>
                                <div class="small text-muted">{{ $done ? __('Completed') : __('Pending') }}</div>
                            </div>
                            <span class="badge {{ $done ? 'text-bg-success' : 'text-bg-secondary' }} rounded-pill">{{ $done ? '✓' : '' }}</span>
                        </li>
                    @endforeach
                </ol>
                <div class="small text-muted mt-3">{{ __('Tracking is demo-based (status field).') }}</div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sn-card p-4 mb-3">
                <h2 class="h6 mb-2">{{ __('Totals') }}</h2>
                <div class="d-flex justify-content-between small"><span>{{ __('Subtotal') }}</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                @php $discountTotal = $order->discounts->sum('amount'); @endphp
                @if ($discountTotal > 0)
                    <div class="d-flex justify-content-between small"><span>{{ __('Discounts') }}</span><span class="text-success">- ${{ number_format($discountTotal, 2) }}</span></div>
                @endif
                <div class="d-flex justify-content-between small"><span>{{ __('Tax') }}</span><span>${{ number_format($order->tax, 2) }}</span></div>
                <div class="d-flex justify-content-between small"><span>{{ __('Shipping') }}</span><span>${{ number_format($order->shipping, 2) }}</span></div>
                <hr>
                <div class="d-flex justify-content-between fw-bold"><span>{{ __('Total') }}</span><span>${{ number_format($order->total, 2) }}</span></div>
            </div>
            @if ($order->payment)
                <div class="sn-card p-4 mb-3">
                    <h2 class="h6 mb-2">{{ __('Payment') }}</h2>
                    <div class="small text-muted">{{ __('Method') }}: {{ $order->payment->method }}</div>
                    <div class="small text-muted">{{ __('Status') }}: {{ $order->payment->status }}</div>
                    @if ($order->payment->transaction_ref)
                        <div class="small sn-mono">{{ $order->payment->transaction_ref }}</div>
                    @endif
                </div>
            @endif
            @if ($order->address)
                <div class="sn-card p-4">
                    <h2 class="h6 mb-2">{{ __('Ship to') }}</h2>
                    <div class="small text-muted">
                        {{ $order->address->line1 }}<br>
                        @if ($order->address->line2){{ $order->address->line2 }}<br>@endif
                        {{ $order->address->city }}, {{ $order->address->region }} {{ $order->address->postal_code }}<br>
                        {{ $order->address->country }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
