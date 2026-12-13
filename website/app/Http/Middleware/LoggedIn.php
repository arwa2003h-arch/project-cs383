<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Orders pages (Mariah): any logged in user (customer, staff, admin)
class LoggedIn
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('token')) {
            return redirect('/login')->with('error', __('orders.login_first'));
        }

        return $next($request);
    }
}
