{{-- Customer: my orders (Mariah) --}}
@extends('layouts.app')

@section('title', __('orders.my_orders'))

@section('content')
@php
    $colors = ['Pending' => 'warning', 'In Progress' => 'info', 'Ready for Pickup' => 'primary', 'Completed' => 'success', 'Cancelled' => 'danger'];
@endphp

<div class="orders-hero mb-4 d-flex justify-content-between align-items-center">
    <div>
        <h1 class="h3 mb-1">{{ __('orders.my_orders') }}</h1>
        <p class="mb-0">{{ __('orders.my_orders_sub') }}</p>
    </div>
    <a href="/orders/create" class="btn btn-light">+ {{ __('orders.new_order') }}</a>
</div>

<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>{{ __('orders.service') }}</th>
                <th>{{ __('orders.items') }}</th>
                <th>{{ __('orders.total') }}</th>
                <th>{{ __('orders.status') }}</th>
                <th>{{ __('orders.actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>#{{ $order['id'] }}</td>
                    <td>{{ $order['service_name'] }}</td>
                    <td>{{ $order['item_count'] }}</td>
                    <td>{{ $order['total_price'] }} {{ __('orders.sar') }}</td>
                    <td>
                        <span class="badge text-bg-{{ $colors[$order['status']] ?? 'secondary' }}">
                            {{ __('orders.statuses.' . $order['status']) }}
                        </span>
                    </td>
                    <td>
                        {{-- edit and cancel only while the order is Pending --}}
                        @if ($order['status'] == 'Pending')
                            <a href="/orders/{{ $order['id'] }}/edit" class="btn btn-sm btn-outline-primary">{{ __('orders.edit') }}</a>
                            <form method="POST" action="/orders/{{ $order['id'] }}/cancel" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger" onclick="return confirm(@js(__('orders.confirm_cancel')))">{{ __('orders.cancel') }}</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">{{ __('orders.no_orders') }}</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
