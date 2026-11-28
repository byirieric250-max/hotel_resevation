<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check whether the user is logged in
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Check whether the user has the customer role
        if (Auth::user()->role !== 'customer') {
            abort(403, 'Access denied. Customers only.');
        }

        // Allow the customer to continue
        return $next($request);
    }
}
