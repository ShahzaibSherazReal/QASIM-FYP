@extends('admin.layouts.app')

@section('page_title', __('Edit product'))
@section('page_subtitle', $product->name)

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-4">
                <form method="POST" action="{{ route('admin.products.update', $product) }}">
                    @csrf
                    @method('PUT')
                    @include('admin.products.form', ['product' => $product])
                    <button class="btn btn-primary mt-3" type="submit">{{ __('Update') }}</button>
                    <a class="btn btn-link mt-3" href="{{ route('admin.products.index') }}">{{ __('Cancel') }}</a>
                </form>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="sn-card p-4 mb-4">
                <h2 class="h6 mb-3">{{ __('Product images') }}</h2>
                <form method="POST" action="{{ route('admin.products.images', $product) }}" enctype="multipart/form-data">
                    @csrf
                    <label class="form-label small">{{ __('Upload image file') }}</label>
                    <div class="input-group mb-2">
                        <input type="file" name="image_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                        <button class="btn btn-outline-primary" type="submit">{{ __('Add') }}</button>
                    </div>
                    <div class="small text-muted mb-2">{{ __('Allowed: JPG, PNG, WEBP (max 3MB).') }}</div>
                    <label class="form-label small">{{ __('Or image URL') }}</label>
                    <input name="image_url" class="form-control" placeholder="https://...">
                </form>
                <hr>
                @php $images = $product->images()->get(); @endphp
                @if ($images->isEmpty())
                    <div class="small text-muted">{{ __('No images yet.') }}</div>
                @else
                    <div class="row g-2">
                        @foreach ($images as $img)
                            <div class="col-6">
                                <img src="{{ $img->url }}" class="img-fluid rounded" alt="" style="aspect-ratio: 3/2; object-fit: cover;">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
