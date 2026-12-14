<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\OrderStatsWidget;
use App\Filament\Widgets\OrdersChartWidget;
use App\Http\Middleware\ForceRussianLocale;
use App\Models\Setting;
use Carbon\Carbon;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function boot(): void
    {
        Filament::serving(function (): void {
            App::setLocale('ru');
            Carbon::setLocale('ru');
        });
    }

    public function panel(Panel $panel): Panel
    {
        $brandName = 'Nocturne';
        try {
            if (Schema::hasTable('settings')) {
                $brandName = Setting::get('brand_name', 'Nocturne') ?: 'Nocturne';
            }
        } catch (\Throwable) {
        }

        return $panel
            ->default()
            ->id('admin')
            ->path(env('ADMIN_PATH', 'manage-cnd-portal'))
            ->brandName($brandName)
            ->brandLogo(asset('storage/brand/logo.png'))
            ->brandLogoHeight('2.25rem')
            ->login()
            ->profile()
            ->colors([
                'primary' => Color::Rose,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                OrderStatsWidget::class,
                OrdersChartWidget::class,
                AccountWidget::class,
            ])
            ->middleware([
                ForceRussianLocale::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
