<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // only admin can continue (role is saved in the session by Norah's login)
        if (session('role') !== 'admin') {
            abort(403);
        }

        return $next($request);
    }
}