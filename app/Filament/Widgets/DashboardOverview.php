<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;

class DashboardOverview extends BaseWidget
{
    protected static ?string $pollingInterval = null;

    public ?string $filter = 'day';

    protected function getFilters(): ?array
    {
        return [
            'day' => 'Day',
            'week' => 'Week',
            'month' => 'Month',
            'year' => 'Year',
        ];
    }


    protected function getStats(): array
    {
        // Summary Data
        $totalCustomer = Customer::count();
        $totalProduct = Product::count();
        $totalSale = Sale::count();
        $growth = $this->getIncomeGrowthPercentage();
        $growthText = $growth['text'];
        $growthIcon = $growth['icon'];

        // Sales Data
        [$salesChartData, $totalSales] = $this->getSalesData($this->filter);

        return [
            Stat::make('Total Income', 'Rp.' . number_format($this->getTotalIncome()))
                ->description($growth['text'])
                ->descriptionIcon($growth['icon'])
                ->color($growth['color'])
                ->icon('heroicon-m-banknotes'),

            Stat::make('Total Customers', number_format($totalCustomer))
                ->icon('heroicon-m-user-group')
                ->description('Target: 200')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success'),

            Stat::make('Total Products', number_format($totalProduct))
                ->icon('heroicon-m-cube')
                ->description('Available products')
                ->descriptionIcon('heroicon-m-cube')
                ->color('warning'),

            Stat::make('Total Sales', number_format($totalSale))
                ->icon('heroicon-m-receipt-percent')
                ->description("Total sales transactions")
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('info'),
        ];
    }

    /**
     * Get sales data based on time filter.
     */

    private function getTotalIncome(): float
    {
        return Sale::sum('total_amount');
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
                $range = collect(range(0, 6))->map(fn($i) => Carbon::now()->startOfWeek()->addDays($i)->format('Y-m-d'));
                break;

            case 'month':
                $startDate = Carbon::now()->startOfMonth();
                $endDate = Carbon::now()->endOfMonth();
                $format = '%Y-%m-%d';
                $range = collect(range(1, Carbon::now()->daysInMonth))->map(fn($d) => Carbon::now()->startOfMonth()->addDays($d - 1)->format('Y-m-d'));
                break;

            case 'year':
                $startDate = Carbon::now()->startOfYear();
                $endDate = Carbon::now()->endOfYear();
                $format = '%Y-%m';
                $range = collect(range(1, 12))->map(fn($m) => Carbon::now()->month($m)->format('Y-m'));
                break;
        }

        $salesData = Sale::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw("DATE_FORMAT(created_at, '{$format}') as period, SUM(total_amount) as total")
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('total', 'period')
            ->toArray();

        $salesChartData = [];
        foreach ($range as $period) {
            $salesChartData[] = $salesData[$period] ?? 0;
        }

        $totalSales = array_sum($salesChartData);

        return [$salesChartData, $totalSales];
    }

    private function getIncomeGrowthPercentage(): array
    {
        $currentTotal = Sale::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        $lastTotal = Sale::whereYear('created_at', now()->subMonth()->year)
            ->whereMonth('created_at', now()->subMonth()->month)
            ->sum('total_amount');

        if ($lastTotal == 0) {
            if ($currentTotal == 0) {
                return [
                    'text' => 'No data this and last month',
                    'icon' => 'heroicon-m-information-circle',
                    'color' => 'gray',
                ];
            }

            return [
                'text' => 'Up from 0 last month',
                'icon' => 'heroicon-m-arrow-trending-up',
                'color' => 'success',
            ];
        }

        $percentChange = (($currentTotal - $lastTotal) / $lastTotal) * 100;
        $arrow = $percentChange >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down';
        $color = $percentChange >= 0 ? 'success' : 'danger';

        if (abs($percentChange) > 300) {
            $factor = number_format($currentTotal / $lastTotal, 2);
            $text = $percentChange > 0
                ? "~{$factor}× from last month"
                : "~{$factor}× from last month";
        } else {
            $text = sprintf('%+.2f%% from last month', $percentChange);
        }

        return [
            'text' => $text,
            'icon' => $arrow,
            'color' => $color,
        ];
    }
}
