<?php

namespace App\Filament\Widgets;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class ActivityChart extends ChartWidget
{
    protected static ?string $heading = 'Estado de facturas';

    protected static ?string $description = 'Distribución actual del portafolio';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $paid     = Invoice::where('status', InvoiceStatus::Paid)->count();
        $pending  = Invoice::where('status', InvoiceStatus::Pending)->count();
        $overdue  = Invoice::where('status', InvoiceStatus::Overdue)->count();
        $canceled = Invoice::where('status', InvoiceStatus::Canceled)->count();

        return [
            'datasets' => [
                [
                    'data'            => [$paid, $pending, $overdue, $canceled],
                    'backgroundColor' => ['#059669', '#d97706', '#dc2626', '#71717a'],
                    'borderWidth'     => 0,
                    'hoverOffset'     => 6,
                ],
            ],
            'labels' => [
                "Pagadas ({$paid})",
                "Pendientes ({$pending})",
                "Vencidas ({$overdue})",
                "Canceladas ({$canceled})",
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'cutout'  => '68%',
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels'   => [
                        'font'     => ['size' => 11],
                        'padding'  => 14,
                        'boxWidth' => 10,
                    ],
                ],
            ],
        ];
    }
}
