<?php

namespace App\Providers\Filament;

use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    /** Nama grup sidebar — dipakai juga oleh setiap Resource ($navigationGroup). */
    public const GROUP_BOOKING = 'Booking & Klien';
    public const GROUP_KONTEN = 'Konten & Etalase';
    public const GROUP_MITRA = 'Kemitraan & Tim';
    public const GROUP_PENGATURAN = 'Pengaturan Situs';

    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin') // URL panel tetap /admin
            ->login()
            ->brandName('Bacirita Wedding · Admin')
            ->brandLogo(asset('logo.png'))
            ->brandLogoHeight('2.75rem')
            ->favicon(asset('favicon-tile.png'))
            ->darkMode(false)
            // Palet monokrom: primary = ink #000000, gray = netral (tanpa rona hangat/dingin)
            ->colors([
                'primary' => [
                    50 => '245, 245, 245',
                    100 => '229, 229, 229',
                    200 => '212, 212, 212',
                    300 => '163, 163, 163',
                    400 => '82, 82, 82',
                    500 => '38, 38, 38',
                    600 => '0, 0, 0',
                    700 => '0, 0, 0',
                    800 => '0, 0, 0',
                    900 => '0, 0, 0',
                    950 => '0, 0, 0',
                ],
                'gray' => Color::Neutral,
                'info' => Color::Neutral,
                'warning' => Color::Amber,
                'success' => Color::Emerald,
                'danger' => Color::Red,
            ])
            ->font('Inter')
            ->renderHook(PanelsRenderHook::HEAD_END, fn (): View => view('filament.admin.theme'))
            ->navigationGroups([
                NavigationGroup::make(self::GROUP_BOOKING),
                NavigationGroup::make(self::GROUP_KONTEN),
                NavigationGroup::make(self::GROUP_MITRA),
                NavigationGroup::make(self::GROUP_PENGATURAN),
            ])
            ->sidebarCollapsibleOnDesktop()
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            // App\Filament\Pages\Dashboard (custom) ikut ter-discover di sini dan menggantikan dashboard bawaan.
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
