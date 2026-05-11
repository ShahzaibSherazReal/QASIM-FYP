<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Support operations') }}</h1>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Orders needing attention') }}</h2>
                @forelse ($openTickets as $order)
                    <div class="d-flex justify-content-between border-bottom border-secondary-subtle py-2 small">
                        <div>
                            <div class="sn-mono">{{ $order->reference }}</div>
                            <div class="text-muted">{{ $order->user?->email }}</div>
                        </div>
                        <span class="badge text-bg-warning">{{ $order->status }}</span>
                    </div>
                @empty
                    <p class="small text-muted mb-0">{{ __('No queued orders in demo data.') }}</p>
                @endforelse
            </div>
        </div>
        <div class="col-lg-6">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Recent chat messages') }}</h2>
                @foreach ($recentChats as $chat)
                    <div class="border-bottom border-secondary-subtle py-2 small">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $chat->sender->name }}</strong>
                            <span class="text-muted">{{ $chat->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted">{{ Str::limit($chat->body, 120) }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
