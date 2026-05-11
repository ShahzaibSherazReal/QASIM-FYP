<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Your orders') }}</h1>
    </x-slot>

    <div class="sn-card p-0 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th>{{ __('Reference') }}</th>
                        <th>{{ __('Total') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th>{{ __('Placed') }}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="sn-mono">{{ $order->reference }}</td>
                            <td>${{ number_format($order->total, 2) }}</td>
                            <td><span class="badge text-bg-secondary">{{ $order->status }}</span></td>
                            <td class="small text-muted">{{ $order->placed_at?->format('M j, Y H:i') }}</td>
                            <td class="text-end"><a class="btn btn-sm btn-outline-primary" href="{{ route('orders.show', $order) }}">{{ __('View') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</x-app-layout>
