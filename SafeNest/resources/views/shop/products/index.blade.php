@extends('layouts.storefront')

@section('title', __('Shop — SafeNest'))

@section('content')
    <div class="row g-4 mb-4" data-animate="reveal">
        <div class="col-lg-8">
            <h1 class="h3 mb-2">{{ __('Smart security catalog') }}</h1>
            <p class="text-muted mb-0">{{ __('CCTV, locks, sensors, alarms, doorbells, and AI surveillance kits.') }}</p>
        </div>
        <div class="col-lg-4">
            <form method="GET" class="d-flex gap-2">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Search') }}">
                <button class="btn btn-primary" type="submit">{{ __('Go') }}</button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <aside class="col-lg-3">
            <div class="sn-card p-3 sn-glass" data-animate="reveal">
                <div class="fw-semibold mb-2">{{ __('Categories') }}</div>
                <form method="GET" class="mb-2">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="brand" value="{{ request('brand') }}">
                    <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                    <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                    <input type="hidden" name="environment" value="{{ request('environment') }}">
                    <input type="hidden" name="connectivity" value="{{ request('connectivity') }}">
                    <input type="hidden" name="min_rating" value="{{ request('min_rating') }}">
                    <input type="hidden" name="feature" value="{{ request('feature') }}">
                    <input type="search" name="category_search" value="{{ request('category_search') }}" class="form-control form-control-sm" placeholder="{{ __('Search category') }}">
                </form>
                <div class="list-group list-group-flush">
                    <a href="{{ route('shop.index', request()->except(['category', 'category_search'])) }}" class="list-group-item list-group-item-action @if (! request('category')) active @endif">{{ __('All') }}</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('shop.index', array_merge(request()->except(['page']), ['category' => $cat->slug])) }}" class="list-group-item list-group-item-action @if (request('category') === $cat->slug) active @endif">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>

            <div class="sn-card p-3 mt-3 sn-glass" data-animate="reveal">
                <div class="fw-semibold mb-2">{{ __('Filters') }}</div>
                <form method="GET" class="small">
                    <input type="hidden" name="q" value="{{ request('q') }}">
                    <input type="hidden" name="category" value="{{ request('category') }}">

                    <div class="mb-2">
                        <label class="form-label">{{ __('Brand') }}</label>
                        <select name="brand" class="form-select form-select-sm">
                            <option value="">{{ __('Any') }}</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand }}" @selected(request('brand') === $brand)>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label">{{ __('Min $') }}</label>
                            <input class="form-control form-control-sm" name="min_price" value="{{ request('min_price') }}" inputmode="decimal">
                        </div>
                        <div class="col-6">
                            <label class="form-label">{{ __('Max $') }}</label>
                            <input class="form-control form-control-sm" name="max_price" value="{{ request('max_price') }}" inputmode="decimal">
                        </div>
                    </div>

                    <div class="mt-2">
                        <label class="form-label">{{ __('Indoor/Outdoor') }}</label>
                        <select name="environment" class="form-select form-select-sm">
                            <option value="">{{ __('Any') }}</option>
                            <option value="indoor" @selected(request('environment') === 'indoor')>{{ __('Indoor') }}</option>
                            <option value="outdoor" @selected(request('environment') === 'outdoor')>{{ __('Outdoor') }}</option>
                            <option value="both" @selected(request('environment') === 'both')>{{ __('Both') }}</option>
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="form-label">{{ __('Wired/Wireless') }}</label>
                        <select name="connectivity" class="form-select form-select-sm">
                            <option value="">{{ __('Any') }}</option>
                            <option value="wired" @selected(request('connectivity') === 'wired')>{{ __('Wired') }}</option>
                            <option value="wireless" @selected(request('connectivity') === 'wireless')>{{ __('Wireless') }}</option>
                            <option value="both" @selected(request('connectivity') === 'both')>{{ __('Both') }}</option>
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="form-label">{{ __('Ratings') }}</label>
                        <select name="min_rating" class="form-select form-select-sm">
                            <option value="">{{ __('Any') }}</option>
                            <option value="4" @selected(request('min_rating') == '4')>{{ __('4+ stars') }}</option>
                            <option value="3" @selected(request('min_rating') == '3')>{{ __('3+ stars') }}</option>
                            <option value="2" @selected(request('min_rating') == '2')>{{ __('2+ stars') }}</option>
                        </select>
                    </div>

                    <div class="mt-2">
                        <label class="form-label">{{ __('Smart features') }}</label>
                        <select name="feature" class="form-select form-select-sm">
                            <option value="">{{ __('Any') }}</option>
                            <option value="mobile_alerts" @selected(request('feature') === 'mobile_alerts')>{{ __('Mobile alerts') }}</option>
                            <option value="tamper_detection" @selected(request('feature') === 'tamper_detection')>{{ __('Tamper detection') }}</option>
                            <option value="encrypted_storage" @selected(request('feature') === 'encrypted_storage')>{{ __('Encrypted storage') }}</option>
                        </select>
                    </div>

                    <div class="d-flex gap-2 mt-3">
                        <button class="btn btn-primary btn-sm w-100" type="submit">{{ __('Apply') }}</button>
                        <a class="btn btn-outline-secondary btn-sm w-100" href="{{ route('shop.index', array_filter(['category' => request('category')])) }}">{{ __('Reset') }}</a>
                    </div>
                </form>
            </div>
        </aside>
        <div class="col-lg-9">
            <div class="row g-4">
                @forelse ($products as $product)
                    @php
                        $previewImage = $product->relationLoaded('images') ? $product->images->first() : null;
                    @endphp
                    <div class="col-md-6">
                        <div class="sn-card h-100 p-4 d-flex flex-column" data-animate="reveal">
                            <a href="{{ route('shop.show', $product) }}" class="d-block mb-3">
                                @if ($previewImage)
                                    <img
                                        src="{{ $previewImage->url }}"
                                        alt="{{ $product->name }}"
                                        class="w-100 rounded-3 border"
                                        style="aspect-ratio: 16 / 10; object-fit: cover; border-color: var(--sn-border) !important;"
                                    >
                                @else
                                    <div class="rounded-3 border d-flex align-items-center justify-content-center text-muted small"
                                        style="aspect-ratio: 16 / 10; border-color: var(--sn-border) !important; background: var(--sn-surface-2);">
                                        {{ __('No image available') }}
                                    </div>
                                @endif
                            </a>
                            <div class="d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="small text-muted">{{ $product->category->name }}</div>
                                    <h2 class="h5 mt-1"><a class="text-decoration-none" href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h2>
                                </div>
                                @if ($product->is_featured)
                                    <span class="badge text-bg-primary">{{ __('Featured') }}</span>
                                @endif
                            </div>
                            <p class="small text-muted flex-grow-1">{{ Str::limit($product->short_description, 140) }}</p>
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                                <form method="POST" action="{{ route('cart.store') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button class="btn btn-sm btn-primary" type="submit">{{ __('Add to cart') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted">{{ __('No products match your filters.') }}</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
@endsection
