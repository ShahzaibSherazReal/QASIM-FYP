@php
    $c = $category;
@endphp

<div class="row g-2">
    <div class="col-md-6">
        <label class="form-label small">{{ __('Name') }}</label>
        <input name="name" class="form-control" value="{{ old('name', $c->name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">{{ __('Slug') }}</label>
        <input name="slug" class="form-control" value="{{ old('slug', $c->slug ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label small">{{ __('Description') }}</label>
        <input name="description" class="form-control" value="{{ old('description', $c->description ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small">{{ __('Sort order') }}</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $c->sort_order ?? 0) }}">
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="cat_active_{{ $c->id ?? 'new' }}" @checked(old('is_active', $c->is_active ?? true))>
            <label class="form-check-label small" for="cat_active_{{ $c->id ?? 'new' }}">{{ __('Active') }}</label>
        </div>
    </div>
</div>

