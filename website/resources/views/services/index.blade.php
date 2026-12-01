@extends('layouts.app')

@section('title', __('services.title'))

@section('content')
<div>
    <h1 class="h3 mb-4">{{ __('services.title') }}</h1>

    @if (count($services) == 0)
        <div class="alert alert-info">{{ __('services.empty') }}</div>
    @endif

    <div class="row g-3">
        @foreach ($services as $service)
            <div class="col-12 col-sm-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h2 class="h5 card-title">
                            {{ app()->getLocale() == 'ar' ? $service['name_ar'] : $service['name_en'] }}
                        </h2>
                        <p class="card-text text-muted mb-0">
                            {{ __('services.price_per_item') }}:
                            <strong>{{ $service['unit_price'] }} {{ __('services.sar') }}</strong>
                        </p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
