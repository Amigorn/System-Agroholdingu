<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\FullInvoicesChart;
use App\Filament\Widgets\AdminAccountWidget;
use App\Filament\Widgets\AdminFilamentInfoWidget;
use App\Filament\Widgets\MyTasksWidget;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TaskStatusChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->brandName(new HtmlString('<span style="color: #61f725; font-weight: bold;">AgroTech Company</span>'))
            ->login()
            ->sidebarCollapsibleOnDesktop()
            ->colors([
                'primary' => '#166534',
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->databaseNotifications()
            ->navigationGroups([
                'Zarządzanie Gospodarstwem',
                'Handel i Finanse',
                'Produkcja Rolna',
                'Magazyn i Zasoby',
            ])
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                AdminAccountWidget::class,
                AdminFilamentInfoWidget::class,
                MyTasksWidget::class,
                TaskStatusChart::class,
                StatsOverview::class,
                RevenueChart::class,
                FullInvoicesChart::class,
            ])
            ->middleware([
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