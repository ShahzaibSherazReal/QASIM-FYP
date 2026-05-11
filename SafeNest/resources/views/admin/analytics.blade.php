@extends('admin.layouts.app')

@section('page_title', __('Analytics'))
@section('page_subtitle', __('Monthly revenue and top-selling products.'))

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Revenue total') }}</div>
                <div class="fs-5 fw-bold">${{ number_format($revenueTotal, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Orders total') }}</div>
                <div class="fs-5 fw-bold">{{ $ordersTotal }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="sn-card p-3">
                <div class="small text-muted">{{ __('Products') }}</div>
                <div class="fs-5 fw-bold">{{ $productsTotal }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Monthly sales') }}</h2>
                <canvas id="monthlyChart" height="140"></canvas>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Top selling products') }}</h2>
                <canvas id="topProductsChart" height="180"></canvas>
            </div>
        </div>
    </div>

    <script>
        const monthly = @json($monthly);
        const topProducts = @json($topProducts);

        const months = monthly.map(r => r.month);
        const revenue = monthly.map(r => Number(r.revenue ?? 0));
        const orders = monthly.map(r => Number(r.orders ?? 0));

        new Chart(document.getElementById('monthlyChart'), {
            type: 'line',
            data: {
                labels: months,
                datasets: [
                    { label: 'Revenue', data: revenue, borderColor: '#0d6efd', tension: 0.25 },
                    { label: 'Orders', data: orders, borderColor: '#6f42c1', tension: 0.25 },
                ]
            },
            options: { responsive: true }
        });

        new Chart(document.getElementById('topProductsChart'), {
            type: 'bar',
            data: {
                labels: topProducts.map(r => r.name),
                datasets: [{ label: 'Qty sold', data: topProducts.map(r => r.qty), backgroundColor: '#0d6efd' }]
            },
            options: { responsive: true, indexAxis: 'y' }
        });
    </script>
@endsection

