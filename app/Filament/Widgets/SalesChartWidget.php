<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Sale;
use Carbon\Carbon;

class SalesChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Sales Overview';
    protected static ?int $sort = 2; // Urutan tampil di dashboard
    public ?string $filter = 'month';

    protected function getFilters(): ?array
    {
        return [
            'day' => 'Day',
            'week' => 'Week',
            'month' => 'Month',
            'year' => 'Year',
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Bisa ganti 'line' kalau mau
    }

    protected function getData(): array
    {
        [$labels, $dataset] = $this->getSalesData($this->filter);

        return [
            'datasets' => [
                [
                    'label' => 'Total Sales',
                    'data' => $dataset,
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $labels,
        ];
    }

    public function getColumnSpan(): int|string|array
    {
        return 'half'; // Ini supaya widget tampil full width
    }

    private function getSalesData(string $filter): array
    {
        $format = '';
        $range = collect();

        switch ($filter) {
            case 'day':
                $startDate = Carbon::now()->startOfDay();
                $endDate = Carbon::now()->endOfDay();
                $format = '%Y-%m-%d';
                $range = collect([Carbon::now()->format('Y-m-d')]);
                break;

            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                $endDate = Carbon::now()->endOfWeek();
                $format = '%Y-%m-%d';
                $range = collect(range(0, 6))->map(fn ($i) => Carbon::now()->startOfWeek()->addDays($i)->format('Y-m-d'));
                break;

            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                $format = '%Y-%m-%d';
                $range = collect(range(1, Carbon::now()->daysInMonth))->map(fn ($d) => Carbon::now()->startOfMonth()->addDays($d - 1)->format('Y-m-d'));
                break;

            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                $format = '%Y-%m';
                $range = collect(range(1, 12))->map(fn ($m) => Carbon::now()->month($m)->format('Y-m'));
                break;
        }

        $salesData = Sale::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as period, SUM(total_amount) as total")
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('total', 'period')
            ->toArray();

        $data = $range->map(fn($period) => $salesData[$period] ?? 0)->toArray();

        return [$range->toArray(), $data];
    }
}
