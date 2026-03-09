<?php

namespace App\Filament\Reports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Carbon\Carbon;

class SalesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected array $headings = [
        'No',
        'Reference',
        'Customer Name',
        'Discount',
        'Total Amount (IDR)',
        'Payment',
        'Change',
        'Date',
        'Created At',
        'Products',
        'Quantities',
        'Prices',
        'Subtotals',
    ];

    public function collection()
    {
        return Sale::with('saleDetails')->get();
    }

    public function headings(): array
    {
        return $this->headings;
    }

    public function map($sale): array
    {
        return [
            $sale->id,
            $sale->reference,
            $sale->customer_name,
            $sale->discount,
            $sale->total_amount,
            $sale->payment,
            $sale->change,
            $sale->date ? Carbon::parse($sale->date)->format('Y-m-d') : null,
            $sale->created_at ? Carbon::parse($sale->created_at)->format('Y-m-d H:i:s') : null,
            $sale->saleDetails->pluck('product_name')->implode(', '),
            $sale->saleDetails->pluck('quantity')->implode(', '),
            $sale->saleDetails->pluck('price')->implode(', '),
            $sale->saleDetails->pluck('subtotal')->implode(', '),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $columnCount = count($this->headings); // Total kolom (misalnya 13)
        $lastColumnLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($columnCount);

        // Apply style ke heading
        $sheet->getStyle("A1:{$lastColumnLetter}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '007BFF'],
            ],
        ]);

        // Border ke semua sel (misalnya baris 1 sampai 1000)
        $sheet->getStyle("A1:{$lastColumnLetter}1000")->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000'],
                ],
            ],
        ]);
    }
}
