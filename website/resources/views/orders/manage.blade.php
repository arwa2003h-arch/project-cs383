{{-- Admin + staff: all orders, change status and number of items (Mariah) --}}
@extends('layouts.app')

@section('title', __('orders.manage_title'))

@section('content')
@php
    $statuses = ['Pending', 'In Progress', 'Ready for Pickup', 'Completed', 'Cancelled'];
    $colors = ['Pending' => 'warning', 'In Progress' => 'info', 'Ready for Pickup' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
@endphp

<div class="orders-hero mb-4">
    <h1 class="h3 mb-1">{{ __('orders.manage_title') }}</h1>
    <p class="mb-0">{{ __('orders.manage_sub') }}</p>
</div>

{{-- filter by status --}}
<form method="GET" action="/orders" class="d-flex gap-2 mb-3" style="max-width: 360px;">
    <select name="status" class="form-select" aria-label="{{ __('orders.status') }}">
        <option value="">{{ __('orders.all_statuses') }}</option>
        @foreach ($statuses as $s)
            <option value="{{ $s }}" @selected(request('status') == $s)>{{ __('orders.statuses.' . $s) }}</option>
        @endforeach
    </select>
    <button class="btn btn-primary">{{ __('orders.filter') }}</button>
</form>

<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('orders.customer') }}</th>
                <th>{{ __('orders.service') }}</th>
                <th>{{ __('orders.total') }}</th>
                <th>{{ __('orders.status') }}</th>
                <th>{{ __('orders.change_status') }} / {{ __('orders.items') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order['id'] }}</td>
                    <td>{{ $order['customer_name'] }}</td>
                    <td>{{ $order['service_name'] }}</td>
                    <td>{{ $order['total_price'] }} {{ __('orders.sar') }}</td>
                    <td>
                        <span class="badge text-bg-{{ $colors[$order['status']] ?? 'secondary' }}">
                            {{ __('orders.statuses.' . $order['status']) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="/orders/{{ $order['id'] }}/status" class="d-flex gap-2">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm" aria-label="{{ __('orders.status') }}">
                                @foreach ($statuses as $s)
                                    <option value="{{ $s }}" @selected($order['status'] == $s)>{{ __('orders.statuses.' . $s) }}</option>
                                @endforeach
                            </select>
                            <input type="number" name="item_count" value="{{ $order['item_count'] }}" min="1" max="100"
                                   class="form-control form-control-sm" style="width: 80px;" aria-label="{{ __('orders.items') }}">
                            <button class="btn btn-sm btn-primary">{{ __('orders.update') }}</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('orders.no_orders_found') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
