<?php

namespace App\Providers\Filament;

use AlizHarb\ActivityLog\ActivityLogPlugin;
use App\Http\Middleware\EnsureUserIsActive;
use BezhanSalleh\FilamentShield\FilamentShieldPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use App\Filament\Widgets\FilamentInfoWidget;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\UserAnnouncements;
use BezhanSalleh\GoogleAnalytics\GoogleAnalyticsPlugin;
use Filament\Navigation\NavigationGroup;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use ShuvroRoy\FilamentSpatieLaravelBackup\FilamentSpatieLaravelBackupPlugin;
use Filament\Support\Facades\FilamentView;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\HtmlString;
use Awcodes\Curator\CuratorPlugin;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {

        FilamentView::registerRenderHook(
            PanelsRenderHook::HEAD_END,
            fn(): HtmlString => new HtmlString('
            <style>
         .fi-wi-stats-overview-stat-label-ctn{
         justify-content:space-between;}

         .fi-input-wrp-content-ctn.fi-input-wrp-content-ctn-ps{display: flex;
    align-items: center;    padding-left: 5px !important;}
    select.fi-select-input.fi-select-input-has-inline-prefix.w-full.cursor-pointer.\[background-size\:0\!important\].\@\[320px\]\:\[background-size\:24px\!important\] {
    padding-left: 5px !important;
}
            </style>
        ')
        );



        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->globalSearch(false)
            ->databaseNotifications()
            ->databaseNotificationsPolling('5s')
            ->brandLogo(asset('images/logo.svg'))
            ->brandLogoHeight('60px')
            ->colors([
                'primary' => Color::Emerald,
            ])
            ->renderHook(
                'panels::head.end',
                fn() => '<link rel="stylesheet" href="' . asset('css/filament-custom.css') . '">'
            )

            ->userMenuItems([
                'profile' => fn(Action $action) => $action
                    ->label(function () {
                        $user = auth()->user();
                        $roles = $user->getRoleNames()
                            ->map(fn($role) => str($role)->title()->replace('_', ' '))
                            ->implode(', ');

                        // We use 'flex flex-col' to stack the spans vertically
                        return new \Illuminate\Support\HtmlString("
                <div class='flex flex-col items-start leading-tight' style='display:flex;flex-direction:column;'>
                    <span class='font-bold'>{$user->name}</span>
                    <span class='text-xs text-gray-500 font-medium' style='font-weight: 400;
    font-size: 12px;'>({$roles})</span>
                </div>
            ");
                    }),
            ])
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Core Operations'),

                NavigationGroup::make()
                    ->label('Content Management'),
                NavigationGroup::make()
                    ->label('Enquiry & CRM'),
                NavigationGroup::make()
                    ->label('Governance'),
                NavigationGroup::make()
                    ->label('Administration'),
                NavigationGroup::make()
                    ->label('Settings'),
                NavigationGroup::make()
                    ->label('Filament Shield'),
                NavigationGroup::make()
                    ->label('CMS Pages'),
                NavigationGroup::make()
                    ->label('Newsletter'),
                NavigationGroup::make()
                    ->label('Profile'),

            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
                UserAnnouncements::class,
                QuickActions::class,


            ])
            ->middleware([
                \App\Http\Middleware\BlockIpMiddleware::class . ':admin',
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                EnsureUserIsActive::class,
                DispatchServingFilamentEvent::class,


            ])
            ->authMiddleware([
                Authenticate::class,
            ])->plugins([
                FilamentShieldPlugin::make(),
                // GoogleAnalyticsPlugin::make(),
                CuratorPlugin::make()
                    ->label('Media Library')
                    ->pluralLabel('Media Library')
                    // ->navigationIcon(Heroicon::OutlinedPhoto)
                    ->navigationGroup('Content Management')
                    ->navigationSort(6)
                    ->showBadge(true)
                    ->registerNavigation(true)
                    ->curations(false)
                    ->fileSwap(true),
                // FilamentSpatieLaravelBackupPlugin::make(),
                ActivityLogPlugin::make()
                    ->label('Log')
                    ->pluralLabel('Logs')
                    ->navigationGroup('System'),
                // \Biostate\FilamentMenuBuilder\FilamentMenuBuilderPlugin::make(),
            ]);
    }
}
