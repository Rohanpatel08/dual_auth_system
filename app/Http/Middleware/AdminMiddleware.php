<?php
// app/Http/Middleware/AdminMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('admin.login');
        }

        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.login')->withErrors(['email' => 'Access denied. Admin privileges required.']);
        }

        if (!auth()->user()->hasVerifiedEmail()) {
            auth()->logout();
            return redirect()->route('admin.login')->withErrors(['email' => 'Please verify your email address.']);
        }

        return $next($request);
    }
}
