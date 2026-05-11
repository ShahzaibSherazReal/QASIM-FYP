@extends('admin.layouts.app')

@section('page_title', __('Orders'))
@section('page_subtitle', __('Monitor fulfillment and payments.'))

@section('content')
    <form class="row g-2 mb-3" method="GET">
        <div class="col-md-4">
            <input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Search ref or email') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">{{ __('All statuses') }}</option>
                @foreach (['pending','processing','shipped','delivered','paid'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">{{ __('Filter') }}</button>
        </div>
        <div class="col-md-3 text-md-end">
            <a class="btn btn-outline-secondary w-100" href="{{ route('admin.reports.orders.csv') }}">{{ __('Export CSV') }}</a>
        </div>
    </form>

    <div class="sn-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Reference') }}</th>
                        <th>{{ __('Customer') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-end">{{ __('Total') }}</th>
                        <th>{{ __('Placed') }}</th>
                        <th class="text-end"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="sn-mono small">{{ $order->reference }}</td>
                            <td class="small">{{ $order->user?->email }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    <select name="status" class="form-select form-select-sm" style="min-width: 9rem;">
                                        @foreach (['pending','processing','paid','shipped','delivered'] as $s)
                                            <option value="{{ $s }}" @selected($order->status === $s)>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-sm btn-outline-primary" type="submit">{{ __('Save') }}</button>
                                </form>
                            </td>
                            <td class="text-end">${{ number_format($order->total, 2) }}</td>
                            <td class="small text-muted">{{ $order->placed_at?->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.orders.show', $order) }}">{{ __('Open') }}</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
@endsection

