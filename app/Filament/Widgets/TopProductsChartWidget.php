<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\SaleDetail;
use Illuminate\Support\Facades\DB;

class TopProductsChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Top 3 Best-Selling Products';
    protected static ?int $sort = 3;

    protected function getType(): string
    {
        return 'doughnut'; // Bisa juga 'pie'
    }

    public function getColumnSpan(): int|string|array
    {
        return 'third'; // Biar berdampingan dengan SalesChartWidget
    }

    protected function getData(): array
    {
        $topProducts = SaleDetail::select('product_name', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('product_name')
            ->orderByDesc('total_sold')
            ->limit(3)
            ->get();

        return [
            'datasets' => [
                [
                    'data' => $topProducts->pluck('total_sold'),
                    'backgroundColor' => ['#f87171', '#60a5fa', '#34d399'], // Warna pie
                ],
            ],
            'labels' => $topProducts->pluck('product_name'),
        ];
    }
}
