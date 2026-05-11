@extends('admin.layouts.app')

@section('page_title', __('Order'))
@section('page_subtitle', $order->reference)

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">{{ __('Items') }}</h2>
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.orders.index') }}">{{ __('Back') }}</a>
                </div>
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
                <h2 class="h6 mb-3">{{ __('Return requests') }}</h2>
                @forelse ($returns as $ret)
                    <div class="border-bottom border-secondary-subtle pb-2 mb-2 small">
                        <div class="d-flex justify-content-between">
                            <span>#{{ $ret->id }} — {{ $ret->status }}</span>
                            <span class="text-muted">{{ $ret->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted">{{ $ret->reason }}</div>
                        <form class="mt-2" method="POST" action="{{ route('admin.returns.status', $ret) }}">
                            @csrf
                            <div class="d-flex gap-2">
                                <select name="status" class="form-select form-select-sm">
                                    @foreach (['requested','approved','rejected','received','refunded'] as $s)
                                        <option value="{{ $s }}" @selected($ret->status === $s)>{{ ucfirst($s) }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-outline-primary">{{ __('Update') }}</button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div class="small text-muted">{{ __('No return requests.') }}</div>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Customer') }}</h2>
                <div class="small">
                    <div class="fw-semibold">{{ $order->user?->name }}</div>
                    <div class="text-muted">{{ $order->user?->email }}</div>
                </div>
                @if ($order->address)
                    <hr>
                    <div class="small text-muted">
                        {{ $order->address->line1 }}<br>
                        @if ($order->address->line2){{ $order->address->line2 }}<br>@endif
                        {{ $order->address->city }}, {{ $order->address->region }} {{ $order->address->postal_code }}<br>
                        {{ $order->address->country }}
                    </div>
                @endif
            </div>

            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Totals') }}</h2>
                @php $discountTotal = $order->discounts->sum('amount'); @endphp
                <div class="d-flex justify-content-between small"><span>{{ __('Subtotal') }}</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                @if ($discountTotal > 0)
                    <div class="d-flex justify-content-between small"><span>{{ __('Discounts') }}</span><span class="text-success">- ${{ number_format($discountTotal, 2) }}</span></div>
                @endif
                <div class="d-flex justify-content-between small"><span>{{ __('Tax') }}</span><span>${{ number_format($order->tax, 2) }}</span></div>
                <div class="d-flex justify-content-between small"><span>{{ __('Shipping') }}</span><span>${{ number_format($order->shipping, 2) }}</span></div>
                <hr>
                <div class="d-flex justify-content-between fw-bold"><span>{{ __('Total') }}</span><span>${{ number_format($order->total, 2) }}</span></div>
                @if ($order->payment)
                    <div class="small text-muted mt-2">{{ __('Payment') }}: {{ strtoupper($order->payment->method) }} — {{ $order->payment->status }}</div>
                @endif
            </div>

            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Update status') }}</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    <div class="input-group">
                        <select name="status" class="form-select">
                            @foreach (['pending','processing','paid','shipped','delivered'] as $s)
                                <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                        <button class="btn btn-outline-primary">{{ __('Save') }}</button>
                    </div>
                </form>
            </div>

            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Refund (simulated)') }}</h2>
                <form method="POST" action="{{ route('admin.orders.refund', $order) }}">
                    @csrf
                    <label class="form-label small">{{ __('Amount') }}</label>
                    <div class="input-group">
                        <input name="amount" class="form-control" inputmode="decimal" placeholder="10.00">
                        <button class="btn btn-outline-danger">{{ __('Refund') }}</button>
                    </div>
                </form>
                <hr>
                <div class="small text-muted mb-2">{{ __('Refund history') }}</div>
                @forelse ($refunds as $rf)
                    <div class="small border-bottom border-secondary-subtle py-2">
                        <div class="d-flex justify-content-between">
                            <span>${{ number_format($rf->amount, 2) }}</span>
                            <span class="text-muted">{{ $rf->status }}</span>
                        </div>
                        <div class="sn-mono text-muted">{{ $rf->reference }}</div>
                    </div>
                @empty
                    <div class="small text-muted">{{ __('No refunds.') }}</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection

