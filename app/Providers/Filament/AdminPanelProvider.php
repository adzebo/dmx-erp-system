<?php

namespace App\Providers\Filament;

use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Illuminate\Support\HtmlString;
use App\Http\Middleware\SetUserLocale;


class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {

    }

  public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandLogo(fn (): HtmlString => new HtmlString('
                <div class="flex items-center space-x-2">
                    <span class="font-bold text-lg text-gray-800" style="margin-bottom:-12px;">DIGITAL MEDIA</span>
                    <img src="' . asset("images/logo.png") . '" class="h-10 w-auto" alt="Digital Media X">
                </div>
            '))
            ->colors([
                'primary' => '#E3083E',
            ])
            ->renderHook(
                'panels::head.start',
                fn() => view('filament.partials.pwa-meta')
            )
            ->renderHook(
                'panels::body.end',
                fn() => view('filament.partials.pwa-sw')
            )
            ->discoverResources(app_path('Filament/Resources'), 'App\\Filament\\Resources')
            ->discoverPages(app_path('Filament/Pages'), 'App\\Filament\\Pages')
->pages([
    \App\Filament\Pages\Dashboard::class, // 👈 your custom page
    \App\Filament\Pages\Profile::class,    // your custom profile page
])
->homeUrl(fn () => \App\Filament\Pages\Dashboard::getUrl(panel: 'admin'))
            ->discoverWidgets(app_path('Filament/Widgets'), 'App\\Filament\\Widgets')
            ->widgets([
                Widgets\AccountWidget::class,
                Widgets\FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
                SetUserLocale::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }

}
