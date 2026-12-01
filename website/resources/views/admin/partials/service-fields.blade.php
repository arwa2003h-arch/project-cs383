{{-- Same fields for the add form and the edit form --}}
@php $key = $service ? $service['id'] : 'new'; @endphp

<div class="mb-3">
    <label class="form-label" for="name_en_{{ $key }}">{{ __('services.name_en') }}</label>
    <input type="text" class="form-control" id="name_en_{{ $key }}" name="name_en" required maxlength="100"
           value="{{ $service['name_en'] ?? old('name_en') }}">
</div>

<div class="mb-3">
    <label class="form-label" for="name_ar_{{ $key }}">{{ __('services.name_ar') }}</label>
    <input type="text" class="form-control" id="name_ar_{{ $key }}" name="name_ar" required maxlength="100" dir="rtl"
           value="{{ $service['name_ar'] ?? old('name_ar') }}">
</div>

<div class="mb-3">
    <label class="form-label" for="unit_price_{{ $key }}">{{ __('services.price') }} ({{ __('services.sar') }})</label>
    <input type="number" class="form-control" id="unit_price_{{ $key }}" name="unit_price" required min="1" max="1000" step="0.5"
           value="{{ $service['unit_price'] ?? old('unit_price') }}">
</div>
