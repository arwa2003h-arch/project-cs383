@extends('layouts.app')

@section('title')
    {{ __('admin_users.edit_title') }}
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">
            <h1 class="h3 mb-4">{{ __('admin_users.edit_title') }}</h1>

            <form method="POST" action="/admin/users/{{ $user['id'] }}" novalidate>
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('admin_users.name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user['name']) }}" maxlength="100"
                           class="form-control @error('name') is-invalid @enderror" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('admin_users.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user['email']) }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">{{ __('admin_users.phone') }}</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user['phone']) }}" maxlength="20"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">{{ __('admin_users.role') }}</label>
                    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
                        @foreach (['customer', 'staff', 'admin'] as $r)
                            <option value="{{ $r }}" @selected(old('role', $user['role']) === $r)>{{ __('admin_users.role_' . $r) }}</option>
                        @endforeach
                    </select>
                    @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('admin_users.new_password') }}</label>
                    <input type="password" id="password" name="password" minlength="8"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">{{ __('admin_users.save') }}</button>
                <a href="/admin/users" class="btn btn-outline-secondary">{{ __('admin_users.cancel') }}</a>
            </form>
        </div>
    </div>
@endsection