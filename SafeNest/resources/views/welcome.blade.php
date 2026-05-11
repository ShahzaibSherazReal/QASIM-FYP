@extends('layouts.storefront')

@section('title', __('SafeNest — AI Smart Home Security'))

@section('content')
    <section class="sn-hero rounded-4 p-4 p-md-5 mb-5 sn-card" data-animate="reveal">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge sn-badge-ai text-primary mb-3">{{ __('AI-assisted protection') }}</span>
                <h1 class="display-5 fw-bold mb-3">{{ __('Secure every entrance. See every detail.') }}</h1>
                <p class="lead text-muted mb-4">
                    {{ __('SafeNest ships enterprise-grade cameras, smart locks, sensors, and AI surveillance kits — curated for modern homes.') }}
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-primary btn-lg" href="{{ route('shop.index') }}">{{ __('Browse catalog') }}</a>
                    @guest
                        <a class="btn btn-outline-secondary btn-lg" href="{{ route('register') }}">{{ __('Create account') }}</a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5">
                <div class="sn-card p-4 sn-glass sn-float">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="fw-semibold">{{ __('Live risk posture') }}</span>
                        <span class="badge text-bg-success">{{ __('Stable') }}</span>
                    </div>
                    <p class="small text-muted mb-0">{{ __('Demo insight: AI correlates motion clusters with delivery patterns to reduce false alerts.') }}</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mb-5" data-animate="reveal">
        <div class="d-flex justify-content-between align-items-end mb-3">
            <h2 class="h4 mb-0">{{ __('Featured hardware') }}</h2>
            <a href="{{ route('shop.index') }}" class="small">{{ __('View all') }}</a>
        </div>
        <div class="row g-4">
            @forelse ($featured as $product)
                @php
                    $previewImage = $product->relationLoaded('images') ? $product->images->first() : null;
                @endphp
                <div class="col-md-6 col-xl-4">
                    <div class="sn-card h-100 p-4 d-flex flex-column">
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
                        <div class="text-muted small">{{ $product->category->name }}</div>
                        <h3 class="h5 mt-1"><a class="text-decoration-none" href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3>
                        <p class="small text-muted flex-grow-1">{{ Str::limit($product->short_description, 110) }}</p>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                            <form method="POST" action="{{ route('cart.store') }}" class="d-inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="btn btn-sm btn-primary">{{ __('Add') }}</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">{{ __('Products will appear after seeding.') }}</p>
            @endforelse
        </div>
    </section>

    <section class="mb-5" data-animate="reveal">
        <h2 class="h4 mb-3">{{ __('Categories') }}</h2>
        <div class="row g-3">
            @foreach ($categories as $cat)
                <div class="col-md-4 col-lg-2">
                    <a href="{{ route('shop.index', ['category' => $cat->slug]) }}" class="text-decoration-none">
                        <div class="sn-card p-3 text-center h-100 sn-glass">
                            <div class="fw-semibold small">{{ $cat->name }}</div>
                            <div class="text-muted small mt-1">{{ Str::limit($cat->description, 36) }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </section>

    @auth
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-end mb-3">
                <h2 class="h4 mb-0">{{ __('Recommended for you') }}</h2>
                <a href="{{ route('ai.recommendations') }}" class="small">{{ __('Open AI recommendations') }}</a>
            </div>
            <div class="row g-4">
                @forelse ($recommended as $product)
                    @php
                        $previewImage = $product->relationLoaded('images') ? $product->images->first() : null;
                    @endphp
                    <div class="col-md-6 col-xl-4">
                        <div class="sn-card h-100 p-4 d-flex flex-column">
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
                            <div class="text-muted small">{{ $product->category->name }}</div>
                            <h3 class="h5 mt-1"><a class="text-decoration-none" href="{{ route('shop.show', $product) }}">{{ $product->name }}</a></h3>
                            <p class="small text-muted flex-grow-1">{{ Str::limit($product->short_description, 110) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold">${{ number_format($product->price, 2) }}</span>
                                <form method="POST" action="{{ route('cart.store') }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-sm btn-primary">{{ __('Add') }}</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="sn-card p-4">
                            <p class="mb-2">{{ __('No personalized recommendations yet.') }}</p>
                            <a class="btn btn-sm btn-primary" href="{{ route('ai.recommendations') }}">{{ __('Generate AI recommendations') }}</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </section>
    @endauth
@endsection
