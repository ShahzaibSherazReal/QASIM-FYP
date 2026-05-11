@extends('layouts.storefront')

@section('title', $product->name.' — SafeNest')

@section('content')
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">{{ __('Shop') }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-lg-7">
            @if ($product->images->isNotEmpty())
                <div id="productGallery" class="carousel slide sn-card overflow-hidden mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($product->images as $idx => $img)
                            <div class="carousel-item @if ($idx === 0) active @endif">
                                <img src="{{ $img->url }}" class="d-block w-100" alt="{{ $product->name }}" style="aspect-ratio: 3 / 2; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                    @if ($product->images->count() > 1)
                        <button class="carousel-control-prev" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">{{ __('Previous') }}</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">{{ __('Next') }}</span>
                        </button>
                    @endif
                </div>
            @endif

            <div class="sn-card p-4 p-md-5 mb-4">
                <div class="sn-badge-ai d-inline-block px-3 py-2 rounded-3 small text-primary mb-3">{{ $product->category->name }}</div>
                @if ($product->brand)
                    <div class="text-muted small mb-1">{{ __('Brand') }}: {{ $product->brand }}</div>
                @endif
                <h1 class="h2 mb-3">{{ $product->name }}</h1>
                <p class="lead text-muted">{{ $product->short_description }}</p>
                <div class="fs-3 fw-bold mb-4">${{ number_format($product->price, 2) }}</div>
                <form method="POST" action="{{ route('cart.store') }}" class="row g-2 align-items-end">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="col-auto">
                        <label class="form-label small">{{ __('Qty') }}</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control" style="width: 5rem;">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary btn-lg" type="submit">{{ __('Add to cart') }}</button>
                    </div>
                    <div class="col-12 small text-muted">{{ __(':n in stock', ['n' => $product->stock]) }}</div>
                </form>
            </div>
            <div class="sn-card p-4">
                <h2 class="h5 mb-3">{{ __('Details') }}</h2>
                <div class="text-muted">{!! nl2br(e($product->description)) !!}</div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('AI & specs') }}</h2>
                <ul class="list-unstyled small mb-0">
                    @foreach ($product->specs ?? [] as $key => $value)
                        <li class="mb-2"><span class="text-muted sn-mono">{{ $key }}</span> — {{ is_array($value) ? json_encode($value) : $value }}</li>
                    @endforeach
                    @if ($product->smart_features)
                        <li class="mb-2">
                            <span class="text-muted sn-mono">{{ __('smart_features') }}</span> —
                            {{ collect($product->smart_features)->map(fn ($f) => str_replace('_', ' ', $f))->map(fn ($s) => ucfirst($s))->join(', ') }}
                        </li>
                    @endif
                    <li class="mb-2"><span class="text-muted sn-mono">{{ __('environment') }}</span> — {{ ucfirst($product->environment) }}</li>
                    <li class="mb-0"><span class="text-muted sn-mono">{{ __('connectivity') }}</span> — {{ ucfirst($product->connectivity) }}</li>
                </ul>
            </div>

            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Reviews') }}</h2>
                @forelse ($product->reviews as $review)
                    <div class="border-bottom border-secondary-subtle pb-3 mb-3">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $review->user->name }}</strong>
                            <span class="text-warning">★ {{ $review->rating }}</span>
                        </div>
                        @if ($review->title)
                            <div class="fw-semibold small mt-1">{{ $review->title }}</div>
                        @endif
                        <p class="small text-muted mb-0">{{ $review->body }}</p>
                    </div>
                @empty
                    <p class="small text-muted mb-0">{{ __('No approved reviews yet.') }}</p>
                @endforelse

                @auth
                    <hr>
                    <form method="POST" action="{{ route('shop.reviews.store', $product) }}" class="small">
                        @csrf
                        <div class="mb-2">
                            <label class="form-label">{{ __('Rating') }}</label>
                            <select name="rating" class="form-select form-select-sm" required>
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">{{ __('Title') }}</label>
                            <input type="text" name="title" class="form-control form-control-sm" value="{{ old('title') }}">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">{{ __('Comment') }}</label>
                            <textarea name="body" class="form-control form-control-sm" rows="3">{{ old('body') }}</textarea>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" type="submit">{{ __('Submit review') }}</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
@endsection
