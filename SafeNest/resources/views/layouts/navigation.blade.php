@php
    $user = auth()->user();
@endphp

<nav class="navbar navbar-expand-lg border-bottom sticky-top sn-glass">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
            SafeNest<span class="text-muted fw-normal small ms-1">AI</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('shop.index') }}">{{ __('Shop') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders.track') }}">{{ __('Track Order') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('cart.index') }}">{{ __('Cart') }}</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('orders.index') }}">{{ __('Orders') }}</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">{{ __('AI Tools') }}</a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('ai.recommendations') }}">{{ __('AI Recommendations') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('ai.risk') }}">{{ __('Risk Analyzer') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('ai.chatbot') }}">{{ __('AI Chatbot') }}</a></li>
                        </ul>
                    </li>
                    @if ($user?->isAdmin())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">{{ __('Admin') }}</a>
                        </li>
                    @endif
                    @if ($user?->hasRole(\App\Models\Role::SUPPORT))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('support.dashboard') }}">{{ __('Support') }}</a>
                        </li>
                    @endif
                    @if ($user?->hasRole(\App\Models\Role::CONSULTANT))
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('consultant.dashboard') }}">{{ __('Consultant') }}</a>
                        </li>
                    @endif
                @endauth
            </ul>
            <form class="d-none d-lg-flex me-3 position-relative" role="search" action="{{ route('shop.index') }}" method="GET" style="min-width: 22rem;">
                <input id="navSearch" name="q" value="{{ request('q') }}" class="form-control form-control-sm" type="search" placeholder="{{ __('Search products…') }}" autocomplete="off">
                <div id="navSearchResults" class="dropdown-menu show shadow-sm sn-card mt-1" style="display:none; width: 100%; max-height: 22rem; overflow:auto;"></div>
            </form>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Log in') }}</a></li>
                    <li class="nav-item"><a class="btn btn-primary btn-sm ms-lg-2" href="{{ route('register') }}">{{ __('Register') }}</a></li>
                @else
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            {{ $user->name }}
                            @if ($user->role)
                                <span class="badge text-bg-secondary ms-1">{{ $user->role->name }}</span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}">{{ __('Dashboard') }}</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">{{ __('Profile') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">{{ __('Log out') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<script>
(() => {
    const input = document.getElementById('navSearch');
    const results = document.getElementById('navSearchResults');
    if (!input || !results) return;

    let t = null;
    const hide = () => { results.style.display = 'none'; results.innerHTML = ''; };
    const render = (items) => {
        if (!items.length) { hide(); return; }
        results.innerHTML = items.map(i => `
            <a class="dropdown-item py-2" href="${i.url}">
                <div class="d-flex justify-content-between gap-2">
                    <div class="fw-semibold">${i.name}</div>
                    <div class="text-muted small">$${i.price}</div>
                </div>
                <div class="small text-muted">${i.description ?? ''}</div>
            </a>
        `).join('');
        results.style.display = 'block';
    };

    input.addEventListener('input', () => {
        clearTimeout(t);
        const q = input.value.trim();
        if (q.length < 2) { hide(); return; }
        t = setTimeout(async () => {
            try {
                const res = await fetch(`{{ route('shop.ajax-search') }}?q=${encodeURIComponent(q)}`, { headers: { 'Accept': 'application/json' }});
                const json = await res.json();
                render(json.data ?? []);
            } catch {
                hide();
            }
        }, 180);
    });
    document.addEventListener('click', (e) => {
        if (!results.contains(e.target) && e.target !== input) hide();
    });
})();
</script>
