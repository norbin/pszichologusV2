<?php

namespace App\Providers\Filament;

use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use LaBoiteACode\FilamentLogsExplorer\FilamentLogsExplorerPlugin;
use ShuvroRoy\FilamentSpatieLaravelBackup\FilamentSpatieLaravelBackupPlugin;

use function Filament\Support\original_request;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->authGuard('web')
            ->homeUrl('/')
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label(fn (): string => __('Content')),

                NavigationGroup::make()
                    ->label(fn (): string => __('LandingPage')),

                NavigationGroup::make()
                    ->label(fn (): string => __('Settings')),

                NavigationGroup::make()
                    ->label(fn (): string => __('System')),

                NavigationGroup::make()
                    ->label(fn (): string => __('Filament Shield')),
            ])
            ->navigationItems([
                NavigationItem::make('Pulse')
                    ->url(fn (): string => route('pulse'))
                    ->icon(Heroicon::OutlinedPresentationChartLine)
                    ->group(fn (): string => __('System'))
                    ->sort(3)
                    ->isActiveWhen(fn (): bool => original_request()->routeIs('pulse')),
                NavigationItem::make('Sitemap')
                    ->url(fn (): string => asset('storage/sitemap.xml'), shouldOpenInNewTab: true)
                    ->icon(Heroicon::OutlinedMap)
                    ->group(fn (): string => __('Settings'))
                    ->sort(2),
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
            ])
            ->plugins([
                FilamentShieldPlugin::make(),
                FilamentSpatieLaravelBackupPlugin::make()
                    ->navigationGroup(__('Settings'))
                    ->navigationSort(0),
                FilamentLogsExplorerPlugin::make()
                    ->navigationLabel('Application logs')
                    ->navigationIcon('heroicon-o-bug-ant')
                    ->activeNavigationIcon('heroicon-s-bug-ant')
                    ->navigationGroup(__('System'))
                    ->navigationSort(99)
                    ->navigationBadge()
                    ->slug('application-logs'),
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
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
