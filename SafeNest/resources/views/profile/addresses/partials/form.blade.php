@php
    $a = $address;
@endphp

<div class="row g-2">
    <div class="col-12">
        <label class="form-label small">{{ __('Label') }}</label>
        <input name="label" class="form-control" value="{{ old('label', $a->label ?? '') }}" placeholder="{{ __('Home / Office') }}">
    </div>
    <div class="col-12">
        <label class="form-label small">{{ __('Line 1') }}</label>
        <input name="line1" class="form-control" value="{{ old('line1', $a->line1 ?? '') }}" required>
    </div>
    <div class="col-12">
        <label class="form-label small">{{ __('Line 2') }}</label>
        <input name="line2" class="form-control" value="{{ old('line2', $a->line2 ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small">{{ __('City') }}</label>
        <input name="city" class="form-control" value="{{ old('city', $a->city ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">{{ __('Region') }}</label>
        <input name="region" class="form-control" value="{{ old('region', $a->region ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label small">{{ __('Postal code') }}</label>
        <input name="postal_code" class="form-control" value="{{ old('postal_code', $a->postal_code ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label small">{{ __('Country (ISO-2)') }}</label>
        <input name="country" maxlength="2" class="form-control text-uppercase" value="{{ old('country', $a->country ?? 'US') }}" required>
    </div>
    <div class="col-12">
        <div class="form-check mt-1">
            <input class="form-check-input" type="checkbox" name="is_default" value="1" id="is_default_{{ $a->id ?? 'new' }}" @checked(old('is_default', $a->is_default ?? false))>
            <label class="form-check-label small" for="is_default_{{ $a->id ?? 'new' }}">{{ __('Set as default') }}</label>
        </div>
    </div>
</div>

