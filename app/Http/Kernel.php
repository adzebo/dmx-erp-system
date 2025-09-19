<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

// Web middleware
use App\Http\Middleware\TrustProxies;
use Illuminate\Foundation\Http\Middleware\PreventRequestsDuringMaintenance;
use Illuminate\Foundation\Http\Middleware\ValidatePostSize;
use Illuminate\Foundation\Http\Middleware\TrimStrings;
use Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull;
use Illuminate\Foundation\Http\Middleware\HandlePrecognitiveRequests;
use App\Http\Middleware\EncryptCookies;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use App\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode; // older versions
use Illuminate\Http\Middleware\HandleCors;


// Custom middleware
use App\Http\Middleware\SetUserLocale;

class Kernel extends HttpKernel
{
protected $middleware = [
    TrustProxies::class,
    \Illuminate\Http\Middleware\HandleCors::class,
    PreventRequestsDuringMaintenance::class,
    ValidatePostSize::class,
    TrimStrings::class,
    ConvertEmptyStringsToNull::class,
];

protected $middlewareGroups = [
    'web' => [
        EncryptCookies::class,
        AddQueuedCookiesToResponse::class,
        StartSession::class,
        // \Illuminate\Session\Middleware\AuthenticateSession::class,
        ShareErrorsFromSession::class,
        VerifyCsrfToken::class,
        SubstituteBindings::class,

        // 👇 Correct place
        \App\Http\Middleware\SetUserLocale::class,
    ],

    'api' => [
        'throttle:api',
        SubstituteBindings::class,
    ],
];
}
