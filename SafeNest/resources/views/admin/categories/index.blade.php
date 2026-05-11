@extends('admin.layouts.app')

@section('page_title', __('Categories'))
@section('page_subtitle', __('Organize the SafeNest catalog.'))

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <form method="POST" action="{{ route('admin.categories.destroy-all') }}" onsubmit="return confirm('{{ __('Delete ALL categories? This will also remove linked products.') }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">{{ __('Delete All') }}</button>
        </form>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="sn-card p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('Name') }}</th>
                                <th>{{ __('Slug') }}</th>
                                <th>{{ __('Active') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categories as $cat)
                                <tr>
                                    <td class="fw-semibold">{{ $cat->name }}</td>
                                    <td class="sn-mono small">{{ $cat->slug }}</td>
                                    <td>
                                        <span class="badge {{ $cat->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $cat->is_active ? __('Yes') : __('No') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#editCat{{ $cat->id }}">
                                            {{ __('Edit') }}
                                        </button>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}" class="d-inline" onsubmit="return confirm('{{ __('Delete this category?') }}');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">{{ __('Delete') }}</button>
                                        </form>
                                    </td>
                                </tr>
                                <tr class="collapse" id="editCat{{ $cat->id }}">
                                    <td colspan="4">
                                        <form class="p-3" method="POST" action="{{ route('admin.categories.update', $cat) }}">
                                            @csrf
                                            @method('PUT')
                                            @include('admin.categories.partials.form', ['category' => $cat])
                                            <button class="btn btn-sm btn-primary mt-2">{{ __('Update') }}</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3">{{ $categories->links() }}</div>
        </div>

        <div class="col-lg-5">
            <div class="sn-card p-4">
                <h2 class="h6 mb-3">{{ __('Create category') }}</h2>
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    @include('admin.categories.partials.form', ['category' => null])
                    <button class="btn btn-primary mt-2">{{ __('Create') }}</button>
                </form>
            </div>
        </div>
    </div>
@endsection

