<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->reference }}</title>
    <style>
        body { font-family: ui-sans-serif, system-ui; padding: 24px; color: #0f172a; }
        .muted { color: #475569; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border-bottom: 1px solid #e2e8f0; padding: 10px 6px; text-align: left; font-size: 14px; }
        .right { text-align: right; }
        .box { border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; }
    </style>
</head>
<body>
    <h1 style="margin:0;">SafeNest</h1>
    <div class="muted">AI-powered Smart Home Security E-commerce Platform</div>

    <div style="display:flex; gap:16px; margin-top:16px; flex-wrap:wrap;">
        <div class="box" style="flex:1; min-width:280px;">
            <div><strong>Invoice:</strong> {{ $order->reference }}</div>
            <div class="muted">Placed: {{ $order->placed_at?->format('Y-m-d H:i') }}</div>
            <div class="muted">Status: {{ $order->status }}</div>
        </div>
        <div class="box" style="flex:1; min-width:280px;">
            <div><strong>Bill/Ship To</strong></div>
            @if ($order->address)
                <div class="muted">
                    {{ $order->address->line1 }}<br>
                    @if ($order->address->line2){{ $order->address->line2 }}<br>@endif
                    {{ $order->address->city }}, {{ $order->address->region }} {{ $order->address->postal_code }}<br>
                    {{ $order->address->country }}
                </div>
            @else
                <div class="muted">N/A</div>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th class="right">Qty</th>
                <th class="right">Unit</th>
                <th class="right">Line</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">${{ number_format($item->unit_price, 2) }}</td>
                    <td class="right">${{ number_format($item->line_total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php
        $discountTotal = $order->discounts->sum('amount');
    @endphp

    <div style="display:flex; justify-content:flex-end; margin-top:16px;">
        <div class="box" style="width:360px;">
            <div style="display:flex; justify-content:space-between;"><span class="muted">Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
            @if ($discountTotal > 0)
                <div style="display:flex; justify-content:space-between;"><span class="muted">Discounts</span><span>- ${{ number_format($discountTotal, 2) }}</span></div>
            @endif
            <div style="display:flex; justify-content:space-between;"><span class="muted">Tax</span><span>${{ number_format($order->tax, 2) }}</span></div>
            <div style="display:flex; justify-content:space-between;"><span class="muted">Shipping</span><span>${{ number_format($order->shipping, 2) }}</span></div>
            <hr style="border:0; border-top:1px solid #e2e8f0; margin:10px 0;">
            <div style="display:flex; justify-content:space-between; font-weight:700;"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
            @if ($order->payment)
                <div class="muted" style="margin-top:10px;">Payment: {{ strtoupper($order->payment->method) }} — {{ $order->payment->status }}</div>
                @if ($order->payment->transaction_ref)
                    <div class="muted">Txn: {{ $order->payment->transaction_ref }}</div>
                @endif
            @endif
        </div>
    </div>
</body>
</html>

