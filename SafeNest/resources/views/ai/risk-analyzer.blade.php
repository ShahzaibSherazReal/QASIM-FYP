@extends('layouts.storefront')

@section('title', __('Home Security Risk Analyzer — SafeNest'))

@section('content')
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="sn-card p-4">
                <h1 class="h5 mb-3">{{ __('Home Security Risk Analyzer') }}</h1>
                <form id="riskForm">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">{{ __('Home size (sq ft)') }}</label>
                        <input class="form-control" name="home_size" type="number" min="300" max="15000" value="1800" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Number of floors') }}</label>
                        <input class="form-control" name="floors" type="number" min="1" max="10" value="2" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Entry points') }}</label>
                        <input class="form-control" name="entry_points" type="number" min="1" max="30" value="4" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">{{ __('Neighborhood type') }}</label>
                        <select class="form-select" name="neighborhood_type">
                            <option value="low">{{ __('Low risk') }}</option>
                            <option value="medium" selected>{{ __('Medium risk') }}</option>
                            <option value="high">{{ __('High risk') }}</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('Outdoor visibility') }}</label>
                        <select class="form-select" name="outdoor_visibility">
                            <option value="high">{{ __('High') }}</option>
                            <option value="medium" selected>{{ __('Medium') }}</option>
                            <option value="low">{{ __('Low') }}</option>
                        </select>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">{{ __('Analyze risk') }}</button>
                </form>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Result') }}</h2>
                <div id="riskResult" class="small text-muted">{{ __('Submit the form to calculate your safety score.') }}</div>
            </div>
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Recommended products') }}</h2>
                <div id="riskProducts" class="row g-3"></div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('riskForm')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const form = e.currentTarget;
            const fd = new FormData(form);
            const payload = {
                home_size: Number(fd.get('home_size')),
                floors: Number(fd.get('floors')),
                entry_points: Number(fd.get('entry_points')),
                neighborhood_type: String(fd.get('neighborhood_type')),
                outdoor_visibility: String(fd.get('outdoor_visibility')),
            };

            const res = await fetch(`{{ route('ai.risk.analyze') }}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': fd.get('_token'),
                },
                body: JSON.stringify(payload),
            });
            const json = await res.json();
            if (!json || json.status !== 'ok') return;
            const r = json.result;

            const cls = r.safety_score >= 75 ? 'text-success' : (r.safety_score >= 45 ? 'text-warning' : 'text-danger');
            document.getElementById('riskResult').innerHTML = `
                <div class="fs-5 ${cls} fw-bold">Safety Score: ${Number(r.safety_score).toFixed(2)} / 100</div>
                <div class="mt-1">Risk Level: <strong>${r.risk_level}</strong></div>
                <div class="text-muted mt-2">${r.summary}</div>
                <div class="small mt-2">Categories: ${(r.recommended_categories || []).join(', ')}</div>
            `;

            document.getElementById('riskProducts').innerHTML = (r.products || []).map((p) => `
                <div class="col-md-6">
                    <div class="border rounded p-3 h-100">
                        <div class="small text-muted">${p.category?.name ?? ''}</div>
                        <div class="fw-semibold"><a href="/shop/${p.slug}">${p.name}</a></div>
                        <div class="small text-muted">${p.short_description ?? ''}</div>
                    </div>
                </div>
            `).join('');
        });
    </script>
@endsection

