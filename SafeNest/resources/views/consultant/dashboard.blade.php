<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Security consultant workspace') }}</h1>
    </x-slot>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('AI risk analyses') }}</h2>
                @foreach ($riskProfiles as $risk)
                    <div class="border-bottom border-secondary-subtle py-2 small">
                        <div class="d-flex justify-content-between">
                            <span>{{ $risk->user->email }}</span>
                            <span class="badge text-bg-info">{{ $risk->risk_score }}</span>
                        </div>
                        <div class="text-muted">{{ $risk->summary }}</div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-6">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('AI surveillance kits in catalog') }}</h2>
                <ul class="list-unstyled small mb-0">
                    @foreach ($kits as $kit)
                        <li class="mb-2 d-flex justify-content-between">
                            <span>{{ $kit->name }}</span>
                            <span class="text-muted">${{ number_format($kit->price, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="sn-card p-4">
        <h2 class="h6 mb-3">{{ __('Top AI recommendations') }}</h2>
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead>
                    <tr>
                        <th>{{ __('User') }}</th>
                        <th>{{ __('Product') }}</th>
                        <th>{{ __('Score') }}</th>
                        <th>{{ __('Reason') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($topRecommendations as $rec)
                        <tr>
                            <td>{{ $rec->user->email }}</td>
                            <td>{{ $rec->product->name }}</td>
                            <td>{{ $rec->relevance_score }}</td>
                            <td class="small text-muted">{{ $rec->reason }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
