<?php

namespace App\Filament\Widgets;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class TopClientsChart extends ChartWidget
{
    protected static ?string $heading = 'Top 8 clientes por ingresos';

    protected static ?string $description = 'Acumulado de facturas pagadas';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 2;

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $clients = Invoice::where('invoices.status', InvoiceStatus::Paid)
            ->join('clients', 'invoices.client_id', '=', 'clients.id')
            ->selectRaw('clients.name, SUM(invoices.total) as total')
            ->groupBy('clients.id', 'clients.name')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $palette = [
            '#3b82f6', '#6366f1', '#8b5cf6', '#ec4899',
            '#f97316', '#eab308', '#22c55e', '#14b8a6',
        ];

        return [
            'datasets' => [
                [
                    'label'           => 'Ingresos',
                    'data'            => $clients->pluck('total')->map(fn ($v) => (float) $v)->toArray(),
                    'backgroundColor' => $palette,
                    'borderRadius'    => 5,
                    'borderSkipped'   => false,
                ],
            ],
            'labels' => $clients->pluck('name')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'indexAxis' => 'y',
            'scales'    => [
                'x' => [
                    'beginAtZero' => true,
                    'grid'        => ['color' => 'rgba(128,128,128,0.08)'],
                    'ticks'       => [
                        'font'     => ['size' => 11],
                        'callback' => "function(v){ return '$' + v.toLocaleString(); }",
                    ],
                ],
                'y' => [
                    'grid'  => ['display' => false],
                    'ticks' => ['font' => ['size' => 11]],
                ],
            ],
            'plugins' => [
                'legend' => ['display' => false],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(ctx){ return ' $' + ctx.parsed.x.toLocaleString('es-CO', {minimumFractionDigits:2}); }",
                    ],
                ],
            ],
        ];
    }
}
