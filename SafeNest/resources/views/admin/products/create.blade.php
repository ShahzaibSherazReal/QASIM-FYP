@extends('admin.layouts.app')

@section('page_title', __('Create product'))
@section('page_subtitle', __('Add a new smart security product.'))

@section('content')
    <div class="sn-card p-4">
        <form method="POST" action="{{ route('admin.products.store') }}">
            @csrf
            @include('admin.products.form', ['product' => new \App\Models\Product()])
            <button class="btn btn-primary mt-3" type="submit">{{ __('Save') }}</button>
            <a class="btn btn-link mt-3" href="{{ route('admin.products.index') }}">{{ __('Cancel') }}</a>
        </form>
    </div>
@endsection
