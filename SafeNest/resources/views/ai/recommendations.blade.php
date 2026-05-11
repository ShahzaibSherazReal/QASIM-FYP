@extends('layouts.storefront')

@section('title', __('AI Recommendations — SafeNest'))

@section('content')
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="sn-card p-4">
                <h1 class="h5 mb-3">{{ __('AI Product Recommendation') }}</h1>
                <p class="small text-muted">{{ __('Generate personalized recommendations and bundles from home profile, browsing, and purchase history.') }}</p>
                <form id="recommendationForm" class="small">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">{{ __('Home size (sq ft)') }}</label>
                        <input name="home_size" type="number" class="form-control" min="300" max="15000" value="1800" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Location') }}</label>
                        <input name="location" class="form-control" placeholder="Urban / Suburban / Rural">
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Category interests') }}</label>
                        <select name="category_interests[]" class="form-select" multiple size="6">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">{{ __('Generate with AI') }}</button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Personalized products') }}</h2>
                <div id="recommendationsList" class="row g-3">
                    @foreach ($recommendations as $row)
                        @php $p = $row->product; @endphp
                        @if ($p)
                            <div class="col-md-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="small text-muted">{{ $p->category?->name }}</div>
                                    <div class="fw-semibold"><a href="{{ route('shop.show', $p) }}">{{ $p->name }}</a></div>
                                    <div class="small text-muted">{{ $row->reason }}</div>
                                    <div class="small mt-2">{{ __('Score') }}: <strong>{{ number_format((float) $row->relevance_score, 2) }}</strong></div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('AI Product Bundles') }}</h2>
                <div id="bundlesList">
                    @forelse ($bundles as $bundle)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="fw-semibold">{{ $bundle->name }}</div>
                                <span class="badge text-bg-info">{{ number_format((float) $bundle->confidence_score, 1) }}</span>
                            </div>
                            <div class="small text-muted">{{ $bundle->reason }}</div>
                        </div>
                    @empty
                        <div class="text-muted small">{{ __('No bundles yet. Generate recommendations to create bundles.') }}</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('recommendationForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.currentTarget;
            const formData = new FormData(form);
            const payload = {
                home_size: Number(formData.get('home_size')),
                location: String(formData.get('location') || ''),
                category_interests: formData.getAll('category_interests[]').map(String),
            };

            const res = await fetch(`{{ route('ai.recommendations.generate') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': formData.get('_token'),
                },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!json || json.status !== 'ok') return;

            const recEl = document.getElementById('recommendationsList');
            recEl.innerHTML = (json.recommendations || []).map((r) => {
                const p = r.product || {};
                return `
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100">
                            <div class="small text-muted">${p.category?.name ?? ''}</div>
                            <div class="fw-semibold"><a href="/shop/${p.slug ?? ''}">${p.name ?? ''}</a></div>
                            <div class="small text-muted">${r.reason ?? ''}</div>
                            <div class="small mt-2">Score: <strong>${r.score ?? 0}</strong></div>
                        </div>
                    </div>`;
            }).join('');

            const bundleEl = document.getElementById('bundlesList');
            bundleEl.innerHTML = (json.bundles || []).map((b) => `
                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fw-semibold">${b.name}</div>
                        <span class="badge text-bg-info">${Number(b.confidence_score).toFixed(1)}</span>
                    </div>
                    <div class="small text-muted">${b.reason ?? ''}</div>
                    <div class="small mt-2">${(b.products || []).map(p => p.name).join(', ')}</div>
                </div>
            `).join('') || `<div class="text-muted small">No bundles generated.</div>`;
        });
    </script>
@endsection

