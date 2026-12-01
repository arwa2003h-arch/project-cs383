@extends('layouts.app')

@section('title')
    {{ __('account.register_title') }}
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="h3 mb-4">{{ __('account.register_title') }}</h1>

            <form method="POST" action="/register" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('account.name') }}</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100"
                           class="form-control @error('name') is-invalid @enderror" required autofocus>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('account.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">{{ __('account.phone') }}</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" maxlength="20"
                           class="form-control @error('phone') is-invalid @enderror">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('account.password') }}</label>
                    <input type="password" id="password" name="password" minlength="8"
                           class="form-control @error('password') is-invalid @enderror" required>
                    <div class="form-text">{{ __('account.password_hint') }}</div>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">{{ __('account.password_confirmation') }}</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('account.register_button') }}</button>
            </form>

            <p class="mt-3 text-center">
                {{ __('account.have_account') }}
                <a href="/login">{{ __('account.login_title') }}</a>
            </p>
        </div>
    </div>
@endsection