<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Session::has('employee')) {
            return redirect()->route('login')->withErrors(['session' => 'Please log in to continue.']);
        }

        return $next($request);
    }
}