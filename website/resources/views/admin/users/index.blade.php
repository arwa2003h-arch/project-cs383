@extends('layouts.app')

@section('title')
    {{ __('admin_users.title') }}
@endsection

@section('content')
    <h1 class="h3 mb-4">{{ __('admin_users.title') }}</h1>

    {{-- add a user --}}
    <div class="card mb-4">
        <div class="card-header">{{ __('admin_users.add_user') }}</div>
        <div class="card-body">
            <form method="POST" action="/admin/users" class="row g-3" novalidate>
                @csrf

                <div class="col-md-4">
                    <label for="name" class="form-label">{{ __('admin_users.name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="email" class="form-label">{{ __('admin_users.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="phone" class="form-label">{{ __('admin_users.phone') }}</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="password" class="form-label">{{ __('admin_users.password') }}</label>
                    <input type="password" id="password" name="password" minlength="8"
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4">
                    <label for="role" class="form-label">{{ __('admin_users.role') }}</label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                        @foreach (['customer', 'staff', 'admin'] as $r)
                            <option value="{{ $r }}" @selected(old('role', 'staff') === $r)>{{ __('admin_users.role_' . $r) }}</option>
                        @endforeach
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">{{ __('admin_users.create') }}</button>
                </div>
            </form>
        </div>
    </div>

    {{-- all users --}}
    <div class="table-responsive">
        <table class="table table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('admin_users.name') }}</th>
                    <th>{{ __('admin_users.email') }}</th>
                    <th>{{ __('admin_users.phone') }}</th>
                    <th>{{ __('admin_users.role') }}</th>
                    <th>{{ __('admin_users.status') }}</th>
                    <th>{{ __('admin_users.actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($users as $u)
                    <tr>
                        <td>{{ $u['id'] }}</td>
                        <td>
                            {{ $u['name'] }}
                            @if (session('user_id') == $u['id'])
                                <span class="text-muted">{{ __('admin_users.you') }}</span>
                            @endif
                        </td>
                        <td>{{ $u['email'] }}</td>
                        <td>{{ $u['phone'] }}</td>
                        <td>
                            <span class="badge {{ $u['role'] === 'admin' ? 'bg-danger' : ($u['role'] === 'staff' ? 'bg-primary' : 'bg-secondary') }}">
                                {{ __('admin_users.role_' . $u['role']) }}
                            </span>
                        </td>
                        <td>
                            @if ($u['is_active'])
                                <span class="badge bg-success">{{ __('admin_users.active') }}</span>
                            @else
                                <span class="badge bg-secondary">{{ __('admin_users.inactive') }}</span>
                            @endif
                        </td>
                        <td class="text-nowrap">
                            <a href="/admin/users/{{ $u['id'] }}/edit" class="btn btn-sm btn-outline-primary">{{ __('admin_users.edit') }}</a>

                            @if ($u['is_active'])
                                {{-- an admin cannot deactivate himself --}}
                                @if (session('user_id') != $u['id'])
                                    <form method="POST" action="/admin/users/{{ $u['id'] }}/deactivate" class="d-inline"
                                          onsubmit="return confirm(@js(__('admin_users.confirm_deactivate')))">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('admin_users.deactivate') }}</button>
                                    </form>
                                @endif
                            @else
                                <form method="POST" action="/admin/users/{{ $u['id'] }}/activate" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">{{ __('admin_users.activate') }}</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">{{ __('admin_users.no_users') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection