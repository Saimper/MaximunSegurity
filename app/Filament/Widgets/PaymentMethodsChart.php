<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\ChartWidget;

class PaymentMethodsChart extends ChartWidget
{
    protected static ?string $heading = 'Métodos de pago';

    protected static ?string $description = 'Distribución por volumen cobrado';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 1;

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $methods = Payment::selectRaw('payment_method, SUM(amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        $palette = ['#3b82f6', '#8b5cf6', '#22c55e', '#f97316', '#ec4899', '#14b8a6'];

        return [
            'datasets' => [
                [
                    'data'            => $methods->pluck('total')->map(fn ($v) => (float) $v)->toArray(),
                    'backgroundColor' => array_slice($palette, 0, $methods->count()),
                    'borderWidth'     => 0,
                    'hoverOffset'     => 6,
                ],
            ],
            'labels' => $methods->pluck('payment_method')->map(fn ($m) => ucfirst((string) $m))->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels'   => [
                        'font'     => ['size' => 11],
                        'padding'  => 14,
                        'boxWidth' => 10,
                    ],
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(ctx){ return ' $' + ctx.parsed.toLocaleString('es-CO', {minimumFractionDigits:2}); }",
                    ],
                ],
            ],
        ];
    }
}
