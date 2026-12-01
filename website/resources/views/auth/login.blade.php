@extends('layouts.app')

@section('title')
    {{ __('account.login_title') }}
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <h1 class="h3 mb-4">{{ __('account.login_title') }}</h1>

            <form method="POST" action="/login" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">{{ __('account.email') }}</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                           class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">{{ __('account.password') }}</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100">{{ __('account.login_button') }}</button>
            </form>

            <p class="mt-3 text-center">
                {{ __('account.no_account') }}
                <a href="/register">{{ __('account.register_title') }}</a>
            </p>
        </div>
    </div>
@endsection