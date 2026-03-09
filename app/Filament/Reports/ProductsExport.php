<?php

namespace App\Filament\Reports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithTitle, WithEvents
{
    public function collection()
    {
        return Product::select(
            'code',
            'name',
            'image',
            'quantity',
            'quantity_alert',
            'unit',
            'cost',
            'price',
            'note',
            'category_id'
        )->get();
    }

    public function headings(): array
    {
        return [
            'Code',
            'Name',
            'Image',
            'Quantity',
            'Quantity Alert',
            'Unit',
            'Cost',
            'Price',
            'Note',
            'Category ID',
        ];
    }

    public function map($row): array
    {
        return [
            $row->code,
            $row->name,
            $row->image,
            $row->quantity,
            $row->quantity_alert,
            $row->unit,
            number_format($row->cost, 2),
            number_format($row->price, 2),
            $row->note,
            $row->category_id,
        ];
    }

    public function title(): string
    {
        return 'Product List';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $event->sheet->getStyle('A1:J1')->applyFromArray([
                    'font' => [
                        'bold' => true,
                        'color' => ['rgb' => 'FFFFFF'],
                    ],
                    'fill' => [
                        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                        'startColor' => ['rgb' => '007BFF'],
                    ],
                ]);
            },
        ];
    }
}
