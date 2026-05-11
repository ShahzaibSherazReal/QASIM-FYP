<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0">{{ __('Addresses') }}</h1>
    </x-slot>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Saved addresses') }}</h2>
                @forelse ($addresses as $a)
                    <div class="border-bottom border-secondary-subtle pb-3 mb-3">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="fw-semibold">
                                    {{ $a->label ?? __('Address') }}
                                    @if ($a->is_default)
                                        <span class="badge text-bg-primary ms-1">{{ __('Default') }}</span>
                                    @endif
                                </div>
                                <div class="small text-muted">
                                    {{ $a->line1 }} @if($a->line2) , {{ $a->line2 }} @endif<br>
                                    {{ $a->city }}, {{ $a->region }} {{ $a->postal_code }}<br>
                                    {{ $a->country }}
                                </div>
                            </div>
                            <form method="POST" action="{{ route('profile.addresses.destroy', $a) }}" onsubmit="return confirm('{{ __('Remove this address?') }}');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">{{ __('Delete') }}</button>
                            </form>
                        </div>

                        <details class="mt-3">
                            <summary class="small">{{ __('Edit') }}</summary>
                            <form class="mt-3" method="POST" action="{{ route('profile.addresses.update', $a) }}">
                                @csrf
                                @method('PUT')
                                @include('profile.addresses.partials.form', ['address' => $a])
                                <button class="btn btn-sm btn-primary mt-2">{{ __('Update') }}</button>
                            </form>
                        </details>
                    </div>
                @empty
                    <p class="small text-muted mb-0">{{ __('No addresses yet.') }}</p>
                @endforelse
            </div>
        </div>

        <div class="col-lg-5">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Add a new address') }}</h2>
                <form method="POST" action="{{ route('profile.addresses.store') }}">
                    @csrf
                    @include('profile.addresses.partials.form', ['address' => null])
                    <button class="btn btn-primary mt-2">{{ __('Save address') }}</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

