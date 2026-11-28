<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check whether the user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check whether the logged-in user is an administrator
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Access denied. Administrators only.');
        }

        // Allow the administrator to continue
        return $next($request);
    }
}
