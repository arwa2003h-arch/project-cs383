<nav class="navbar navbar-expand-lg navbar-dark bg-dark" aria-label="{{ __('layout.main_menu') }}">
    <div class="container">
        <a class="navbar-brand" href="/">{{ __('layout.app_name') }}</a>

        {{-- menu button on small screens --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="{{ __('layout.toggle_menu') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto">
                {{-- everyone --}}
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">{{ __('layout.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('services') ? 'active' : '' }}" href="/services">{{ __('layout.services') }}</a>
                </li>

                {{-- customer only --}}
                @if (session('role') === 'customer')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('my-orders') ? 'active' : '' }}" href="/my-orders">{{ __('layout.my_orders') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('notifications') ? 'active' : '' }}" href="/notifications">{{ __('layout.notifications') }}</a>
                    </li>
                @endif

                {{-- admin and staff --}}
                @if (in_array(session('role'), ['admin', 'staff']))
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('orders') ? 'active' : '' }}" href="/orders">{{ __('layout.orders') }}</a>
                    </li>
                @endif

                {{-- admin only --}}
                @if (session('role') === 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/services') ? 'active' : '' }}" href="/admin/services">{{ __('layout.manage_services') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('admin/users') ? 'active' : '' }}" href="/admin/users">{{ __('layout.users') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">{{ __('layout.dashboard') }}</a>
                    </li>
                @endif
            </ul>

            <ul class="navbar-nav align-items-lg-center">
                {{-- language switch: show the other language --}}
                <li class="nav-item">
                    @if (app()->getLocale() == 'ar')
                        <a class="nav-link" href="/lang/en" lang="en">English</a>
                    @else
                        <a class="nav-link" href="/lang/ar" lang="ar">العربية</a>
                    @endif
                </li>

                @if (session('token'))
                    {{-- logged in: name + logout --}}
                    <li class="nav-item">
                        <span class="navbar-text mx-2">{{ session('name') }}</span>
                    </li>
                    <li class="nav-item">
                        {{-- TODO: /logout route comes with Norah's login pages --}}
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">{{ __('layout.logout') }}</button>
                        </form>
                    </li>
                @else
                    {{-- guest: login + register --}}
                    <li class="nav-item">
                        <a class="nav-link" href="/login">{{ __('layout.login') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/register">{{ __('layout.register') }}</a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</nav>