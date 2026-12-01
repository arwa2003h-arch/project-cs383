@extends('layouts.app')

@section('title', __('services.manage'))

@section('content')
<div>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3 mb-0">{{ __('services.manage') }}</h1>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            + {{ __('services.add') }}
        </button>
    </div>

    {{-- success / error messages are shown by the layout (Layan) --}}
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>{{ __('services.name_en') }}</th>
                    <th>{{ __('services.name_ar') }}</th>
                    <th>{{ __('services.price') }}</th>
                    <th>{{ __('services.status') }}</th>
                    <th>{{ __('services.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td>{{ $service['id'] }}</td>
                        <td>{{ $service['name_en'] }}</td>
                        <td>{{ $service['name_ar'] }}</td>
                        <td>{{ $service['unit_price'] }} {{ __('services.sar') }}</td>
                        <td>
                            @if ($service['is_active'])
                                <span class="badge bg-success">{{ __('services.active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('services.inactive') }}</span>
                            @endif
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#editModal{{ $service['id'] }}">
                                {{ __('services.edit') }}
                            </button>

                            @if ($service['is_active'])
                                <form action="{{ route('admin.services.deactivate', $service['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">{{ __('services.deactivate') }}</button>
                                </form>
                            @else
                                <form action="{{ route('admin.services.activate', $service['id']) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button class="btn btn-sm btn-outline-success">{{ __('services.activate') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{-- Edit windows: they are outside the table because a form can't be inside <tbody> --}}
@foreach ($services as $service)
    {{-- Edit modal for this service --}}
    <div class="modal fade" id="editModal{{ $service['id'] }}" tabindex="-1" aria-labelledby="editTitle{{ $service['id'] }}" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content" action="{{ route('admin.services.update', $service['id']) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h2 class="modal-title h5" id="editTitle{{ $service['id'] }}">{{ __('services.edit') }}</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('services.close') }}"></button>
                </div>
                <div class="modal-body">
                    @include('admin.partials.service-fields', ['service' => $service])
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">{{ __('services.save') }}</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Add modal --}}
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addTitle" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" action="{{ route('admin.services.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h2 class="modal-title h5" id="addTitle">{{ __('services.add') }}</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('services.close') }}"></button>
            </div>
            <div class="modal-body">
                @include('admin.partials.service-fields', ['service' => null])
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">{{ __('services.save') }}</button>
            </div>
        </form>
    </div>
</div>
@endsection
