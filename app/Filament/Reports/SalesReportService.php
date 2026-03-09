<?php

namespace App\Filament\Reports;

use App\Models\Sale;
use Carbon\Carbon;

class SalesReportService
{
    public function getSalesData(string $period)
    {
        $query = Sale::query();

        match ($period) {
            'day' => $query->whereDate('date', Carbon::today()),
            'week' => $query->whereBetween('date', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek(),
            ]),
            'month' => $query->whereMonth('date', now()->month)
                             ->whereYear('date', now()->year),
            'year' => $query->whereYear('date', now()->year),
            default => $query,
        };

        return $query->with('saleDetails')->orderBy('date', 'desc')->get();
    }
}
