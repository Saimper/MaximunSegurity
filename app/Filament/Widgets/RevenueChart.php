<?php

namespace App\Filament\Widgets;

use App\Enums\InvoiceStatus;
use App\Models\Invoice;
use Filament\Widgets\ChartWidget;

class RevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Ingresos por mes';

    protected static ?string $description = 'Comparativo año actual vs año anterior';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 2;

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $thisYear = $this->getMonthlyRevenue(now()->year);
        $lastYear = $this->getMonthlyRevenue(now()->year - 1);

        $labels = [];
        for ($m = 1; $m <= 12; $m++) {
            $labels[] = now()->month($m)->locale('es')->isoFormat('MMM');
        }

        return [
            'datasets' => [
                [
                    'label'           => (string) now()->year,
                    'data'            => $thisYear,
                    'borderColor'     => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'borderWidth'     => 2,
                    'pointBackgroundColor' => '#3b82f6',
                    'pointRadius'     => 3,
                    'tension'         => 0.4,
                    'fill'            => true,
                ],
                [
                    'label'           => (string) (now()->year - 1),
                    'data'            => $lastYear,
                    'borderColor'     => '#94a3b8',
                    'backgroundColor' => 'transparent',
                    'borderWidth'     => 1.5,
                    'borderDash'      => [4, 4],
                    'pointBackgroundColor' => '#94a3b8',
                    'pointRadius'     => 2,
                    'tension'         => 0.4,
                    'fill'            => false,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'interaction' => ['mode' => 'index', 'intersect' => false],
            'scales'      => [
                'y' => [
                    'beginAtZero' => true,
                    'grid'        => ['color' => 'rgba(128,128,128,0.08)'],
                    'ticks'       => [
                        'font'     => ['size' => 11],
                        'callback' => "function(v){ return '$' + v.toLocaleString(); }",
                    ],
                ],
                'x' => [
                    'grid'  => ['display' => false],
                    'ticks' => ['font' => ['size' => 11]],
                ],
            ],
            'plugins' => [
                'legend' => [
                    'position' => 'top',
                    'align'    => 'end',
                    'labels'   => ['font' => ['size' => 11], 'boxWidth' => 12, 'padding' => 16],
                ],
                'tooltip' => [
                    'callbacks' => [
                        'label' => "function(ctx){ return ' $' + ctx.parsed.y.toLocaleString('es-CO', {minimumFractionDigits:2}); }",
                    ],
                ],
            ],
        ];
    }

    /** @return float[] */
    private function getMonthlyRevenue(int $year): array
    {
        $rows = Invoice::where('status', InvoiceStatus::Paid)
            ->whereYear('paid_date', $year)
            ->selectRaw('MONTH(paid_date) as month, SUM(total) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $data[] = (float) ($rows[$m] ?? 0);
        }

        return $data;
    }
}
