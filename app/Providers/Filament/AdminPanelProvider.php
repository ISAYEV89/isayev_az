<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\ModulesWidget;
use App\Modules\Derslikler\DersliklerPlugin;
use App\Support\Modules;
use Filament\Enums\ThemeMode;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('')
            ->login()
            ->brandName('Isayev')
            // Görünüş: tünd rejim, göy vurğu, Inter şrifti
            ->defaultThemeMode(ThemeMode::Dark)
            ->colors([
                'primary' => Color::Blue,
                'gray' => Color::Zinc,
            ])
            ->font('Inter')
            ->sidebarCollapsibleOnDesktop()
            ->sidebarWidth('16rem')
            ->spa()
            // Öz CSS və JS fayllarımız (public/css/isayev.css, public/js/isayev.js) — build tələb etmir
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<link rel="stylesheet" href="' . asset('css/isayev.css') . '?v=' . filemtime(public_path('css/isayev.css')) . '">'
                    . '<script charset="utf-8" src="' . asset('js/isayev.js') . '?v=' . filemtime(public_path('js/isayev.js')) . '"></script>',
            )
            // Yuxarı paneldə açıq/tünd rejim düyməsi
            ->renderHook(
                PanelsRenderHook::USER_MENU_BEFORE,
                fn (): string => view('filament.theme-toggle')->render(),
            )
            ->plugins([
                // Modullar — hər biri app/Modules/<Ad> qovluğundadır
                DersliklerPlugin::make(),
            ])
            // Hələ qurulmamış modullar menyuda "tezliklə" kimi görünür
            ->navigationItems(array_map(
                fn (array $m) => NavigationItem::make($m['label'])
                    ->icon($m['icon'])
                    ->url('#')
                    ->badge('tezliklə', color: 'gray')
                    ->sort($m['sort']),
                Modules::upcoming(),
            ))
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                ModulesWidget::class,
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
