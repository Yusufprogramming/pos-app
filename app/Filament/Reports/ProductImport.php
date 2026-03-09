<?php

namespace App\Filament\Reports;

use App\Models\Product;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class ProductsImport implements ToCollection, WithHeadingRow
{
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            Product::create([
                'code' => $row['code'],
                'name' => $row['name'],
                'image' => $row['image'],
                'quantity' => $row['quantity'],
                'quantity_alert' => $row['quantity_alert'],
                'unit' => $row['unit'],
                'cost' => $row['cost'],
                'price' => $row['price'],
                'note' => $row['note'],
                'category_id' => $row['category_id'],
            ]);
        }
    }
}
