<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\ActivityChart;
use App\Filament\Widgets\PaymentMethodsChart;
use App\Filament\Widgets\RevenueChart;
use App\Filament\Widgets\StatsOverview;
use App\Filament\Widgets\TopClientsChart;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use App\Filament\Pages\Dashboard;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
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
            ->login()
            ->brandLogo(new HtmlString('<div style="display:flex;align-items:center;gap:0.5rem;"><img src="' . asset('logo.png') . '" style="height:2rem;"><span style="color:#f59e0b;font-weight:700;font-size:1rem;letter-spacing:0.01em;">Maximun Segurity</span></div>'))
            ->brandLogoHeight('2rem')
            ->favicon(asset('logo.png'))
            ->colors([
                'primary' => Color::Slate,
                'gray'    => Color::Zinc,
                'danger'  => Color::Red,
                'info'    => Color::Sky,
                'success' => Color::Emerald,
                'warning' => Color::Amber,
            ])
            ->maxContentWidth(MaxWidth::Full)
            ->sidebarCollapsibleOnDesktop()
            ->renderHook(
                'panels::head.end',
                fn (): HtmlString => new HtmlString($this->customStyles()),
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->widgets([
                StatsOverview::class,
                RevenueChart::class,
                ActivityChart::class,
                TopClientsChart::class,
                PaymentMethodsChart::class,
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

    private function customStyles(): string
    {
        return <<<'CSS'
        <style>
            /* ── Badges sólidos (ambos modos) ────────────────────── */
            .fi-badge {
                font-size: 0.6875rem !important;
                font-weight: 600 !important;
                padding: 0.2rem 0.5rem !important;
                border-radius: 4px !important;
            }

            .fi-badge-color-success {
                background-color: #059669 !important;
                color: #ffffff !important;
            }

            .fi-badge-color-danger {
                background-color: #dc2626 !important;
                color: #ffffff !important;
            }

            .fi-badge-color-warning {
                background-color: #d97706 !important;
                color: #ffffff !important;
            }

            .fi-badge-color-info {
                background-color: #0284c7 !important;
                color: #ffffff !important;
            }

            .fi-badge-color-gray {
                background-color: #52525b !important;
                color: #ffffff !important;
            }

            /* ── Tipografía / jerarquía ──────────────────────────── */
            .fi-wi-stats-overview-stat-value {
                font-size: 1.75rem !important;
                font-weight: 700 !important;
                line-height: 1 !important;
            }

            .fi-wi-stats-overview-stat-label {
                font-size: 0.8125rem !important;
                font-weight: 500 !important;
            }

            .fi-wi-chart-heading {
                font-size: 0.9375rem !important;
                font-weight: 600 !important;
            }

            .fi-page-header-heading {
                font-size: 1.25rem !important;
                font-weight: 700 !important;
            }

            .fi-ta-header-cell {
                font-size: 0.75rem !important;
                font-weight: 600 !important;
                letter-spacing: 0.04em !important;
                text-transform: uppercase !important;
            }

            .fi-ta-cell {
                font-size: 0.875rem !important;
            }
        </style>
        CSS;
    }
}
