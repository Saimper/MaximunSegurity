<?php

namespace App\Filament\Widgets;

use App\Enums\InvoiceStatus;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        $totalRevenue  = Invoice::where('status', InvoiceStatus::Paid)->sum('total');
        $pendingAmount = Invoice::whereIn('status', [InvoiceStatus::Pending, InvoiceStatus::Overdue])->sum('total');
        $overdueCount  = Invoice::where('status', InvoiceStatus::Overdue)->count();
        $clientCount   = Client::count();

        $revenueThisMonth = Invoice::where('status', InvoiceStatus::Paid)
            ->whereMonth('paid_date', now()->month)
            ->whereYear('paid_date', now()->year)
            ->sum('total');

        $revenueLastMonth = Invoice::where('status', InvoiceStatus::Paid)
            ->whereMonth('paid_date', now()->subMonth()->month)
            ->whereYear('paid_date', now()->subMonth()->year)
            ->sum('total');

        $pct = $revenueLastMonth > 0
            ? round((($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100, 1)
            : 0;

        $invoicesThisMonth = Invoice::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return [
            Stat::make('Ingresos totales', '$' . number_format($totalRevenue, 2))
                ->description(($pct >= 0 ? '+' : '') . $pct . '% vs mes anterior')
                ->descriptionIcon($pct >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($pct >= 0 ? 'success' : 'danger')
                ->chart(
                    Invoice::where('status', InvoiceStatus::Paid)
                        ->whereYear('paid_date', now()->year)
                        ->selectRaw('MONTH(paid_date) as month, SUM(total) as total')
                        ->groupBy('month')
                        ->orderBy('month')
                        ->pluck('total')
                        ->toArray()
                ),

            Stat::make('Por cobrar', '$' . number_format($pendingAmount, 2))
                ->description($overdueCount . ' facturas vencidas')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color($overdueCount > 0 ? 'danger' : 'warning'),

            Stat::make('Clientes registrados', number_format($clientCount))
                ->description('Total en el sistema')
                ->descriptionIcon('heroicon-m-users')
                ->color('info'),

            Stat::make('Facturas este mes', number_format($invoicesThisMonth))
                ->description(now()->format('F Y'))
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),
        ];
    }
}
