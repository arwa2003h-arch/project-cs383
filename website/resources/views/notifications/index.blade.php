@extends('layouts.app')

@section('title', __('notifications.title'))

@section('content')
<div>
    <h1 class="h3 mb-4">{{ __('notifications.title') }}</h1>

    @if (count($notifications) == 0)
        <div class="alert alert-info">{{ __('notifications.empty') }}</div>
    @endif

    <ul class="list-group">
        @foreach ($notifications as $notification)
            @php
                // the message is "English | Arabic", show the part for the current language
                $parts = explode(' | ', $notification['message']);
                $text = app()->getLocale() == 'ar' ? ($parts[1] ?? $parts[0]) : $parts[0];
            @endphp

            <li class="list-group-item d-flex justify-content-between align-items-center
                       {{ $notification['is_read'] ? '' : 'list-group-item-primary' }}">
                <div>
                    <div class="{{ $notification['is_read'] ? '' : 'fw-bold' }}">{{ $text }}</div>
                    <small class="text-muted">{{ \Carbon\Carbon::parse($notification['created_at'])->diffForHumans() }}</small>
                </div>

                @if (!$notification['is_read'])
                    <form action="{{ route('notifications.read', $notification['id']) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="btn btn-sm btn-outline-secondary">{{ __('notifications.mark_read') }}</button>
                    </form>
                @endif
            </li>
        @endforeach
    </ul>
</div>
@endsection
