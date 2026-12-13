<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{ __('layout.app_name') }}</title>

    {{-- Bootstrap: RTL file for Arabic, normal file for English --}}
    @if (app()->getLocale() == 'ar')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.rtl.min.css">
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
    @endif

    {{-- icons + Fresh Laundry teal theme (same look on every page) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- accessibility: keyboard users can jump to the content --}}
    <a href="#main-content" class="visually-hidden-focusable">{{ __('layout.skip') }}</a>

    @include('partials.nav')

    <main id="main-content" class="container my-4 flex-grow-1">
        {{-- flash messages from controllers --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="fl-footer text-center py-3">
        {{ __('layout.footer') }}
    </footer>

    {{-- Bootstrap JS: for modals, dropdowns and the mobile menu --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>