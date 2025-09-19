<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SetUserLocale
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            Log::info('SetUserLocale middleware running, user lang = ' . Auth::user()->language);
            app()->setLocale(Auth::user()->language ?? 'de');
        } else {
            Log::info('SetUserLocale middleware running, but no auth user');
        }

        return $next($request);
    }
}
