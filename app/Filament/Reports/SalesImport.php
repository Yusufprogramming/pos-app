<?php

namespace App\Filament\Reports;

use App\Models\Sale;
use App\Models\SaleDetail;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Str;
use Carbon\Carbon;

class SalesImport implements ToCollection, WithHeadingRow
{
    public int $rowCount = 0;
    public int $duplicateCount = 0;

    public function getRowCount(): int
    {
        return $this->rowCount;
    }

    public function getDuplicateCount(): int
    {
        return $this->duplicateCount;
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            if (empty($row['customer_name'])) {
                continue;
            }

            $reference = $row['reference'] ?? null;

            // Cek duplikat berdasarkan reference
            if ($reference && Sale::where('reference', $reference)->exists()) {
                $this->duplicateCount++;
                continue;
            }

            // Buat Sale
            $sale = Sale::create([
                'customer_name' => $row['customer_name'],
                'discount' => (int) ($row['discount'] ?? 0),
                'total_amount' => (int) ($row['total_amount_idr'] ?? 0),
                'payment' => (int) ($row['payment'] ?? 0),
                'change' => (int) ($row['change'] ?? 0),
                'reference' => $reference ?? 'INV-' . now()->format('YmdHis') . '-' . Str::random(5),
                'date' => !empty($row['date']) ? Carbon::parse($row['date']) : now(),
                'created_at' => !empty($row['created_at']) ? Carbon::parse($row['created_at']) : now(),
            ]);

            // Pecah data detail
            $products = array_map('trim', explode(',', $row['products'] ?? ''));
            $quantities = array_map('trim', explode(',', $row['quantities'] ?? ''));
            $prices = array_map('trim', explode(',', $row['prices'] ?? ''));
            $subtotals = array_map('trim', explode(',', $row['subtotals'] ?? ''));

            foreach ($products as $index => $productName) {
                if (empty($productName)) continue;

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'product_name' => $productName,
                    'quantity' => (int) ($quantities[$index] ?? 1),
                    'price' => (int) ($prices[$index] ?? 0),
                    'subtotal' => (int) ($subtotals[$index] ?? 0),
                    'code' => '',
                    'product_id' => null,
                ]);
            }

            $this->rowCount++;
        }
    }
}
