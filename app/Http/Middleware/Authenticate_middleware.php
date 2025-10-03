<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class Authenticate_middleware
{
    public function handle(Request $request, Closure $next)
    {
        // If not logged in, redirect to login
        if (!Auth::check()) {
            return redirect('/auth/login')->with('error', 'You must log in first.');
        }

        /** @var \Illuminate\Http\Response $response */
        $response = $next($request);

        // Prevent caching
        return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }
}