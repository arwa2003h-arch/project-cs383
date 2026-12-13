<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('token')) {
            return redirect('/login')->with('error', __('admin_users.login_first'));
        }

        if (session('role') !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}