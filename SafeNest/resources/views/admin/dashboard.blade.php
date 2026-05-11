@extends('admin.layouts.app')

@section('page_title', __('Dashboard'))
@section('page_subtitle', __('Overview of sales, operations, and risk signals.'))

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Users') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['users'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Products') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['products'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Orders') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['orders'] }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Revenue (demo)') }}</div>
                <div class="fs-5 fw-bold">${{ number_format($stats['revenue'], 2) }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">{{ __('Recent orders') }}</h2>
                    <a class="small" href="{{ route('admin.orders.index') }}">{{ __('View all') }}</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-striped mb-0">
                        <thead>
                            <tr>
                                <th>{{ __('Ref') }}</th>
                                <th>{{ __('Customer') }}</th>
                                <th>{{ __('Total') }}</th>
                                <th>{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentOrders as $order)
                                <tr>
                                    <td class="sn-mono small"><a href="{{ route('admin.orders.show', $order) }}">{{ $order->reference }}</a></td>
                                    <td>{{ $order->user?->email }}</td>
                                    <td>${{ number_format($order->total, 2) }}</td>
                                    <td><span class="badge text-bg-secondary">{{ $order->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Fraud alerts') }}</h2>
                @forelse ($fraudAlerts as $log)
                    <div class="border-bottom border-secondary-subtle pb-2 mb-2 small">
                        <span class="badge text-bg-danger me-1">{{ $log->severity }}</span>
                        <span class="text-muted">{{ $log->event_type }}</span>
                        <div class="text-muted">{{ $log->created_at->diffForHumans() }}</div>
                    </div>
                @empty
                    <p class="small text-muted mb-0">{{ __('No elevated alerts.') }}</p>
                @endforelse
            </div>
            <div class="d-grid gap-2 mt-3">
                <a class="btn btn-primary" href="{{ route('admin.products.index') }}">{{ __('Manage products') }}</a>
                <a class="btn btn-outline-secondary" href="{{ route('admin.analytics') }}">{{ __('Open analytics') }}</a>
            </div>
        </div>
    </div>
@endsection
