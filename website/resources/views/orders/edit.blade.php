{{-- Customer: edit a Pending order (Mariah) --}}
@extends('layouts.app')

@section('title', __('orders.edit_order', ['id' => $order['id']]))

@section('content')
<div class="card mx-auto" style="max-width: 520px;">
    <div class="card-body p-4">
        <h1 class="h4 form-title mb-4">{{ __('orders.edit_order', ['id' => $order['id']]) }}</h1>

        <form method="POST" action="/orders/{{ $order['id'] }}">
            @csrf
            @method('PUT')

            <label for="service" class="form-label">{{ __('orders.service') }}</label>
            <select name="service_id" id="service" class="form-select mb-3" required>
                @foreach ($services as $service)
                    <option value="{{ $service['id'] }}" @selected($service['id'] == $order['service_id'])>{{ $service['name_en'] }} - {{ $service['unit_price'] }} {{ __('orders.sar') }}</option>
                @endforeach
            </select>

            <label for="count" class="form-label">{{ __('orders.number_of_items') }}</label>
            <input type="number" name="item_count" id="count" value="{{ $order['item_count'] }}" min="1" max="100" class="form-control mb-4" required>

            <button class="btn btn-primary">{{ __('orders.save_changes') }}</button>
            <a href="/orders" class="btn btn-outline-secondary">{{ __('orders.back') }}</a>
        </form>
    </div>
</div>
@endsection
