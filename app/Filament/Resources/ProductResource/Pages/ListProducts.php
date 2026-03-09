<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Reports\ProductImport;
use App\Filament\Reports\ProductsExport as ReportsProductsExport;
use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ListProducts extends ListRecords
{
    protected static string $resource = ProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),

            Action::make('import')
                ->label('Import Data')
                ->icon('heroicon-o-document-arrow-down')
                ->modalSubmitActionLabel('Import')
                ->color('success')
                ->form([
                    FileUpload::make('file')
                        ->label('Upload Excel File')
                        ->disk('local') // atau 'public' kalau mau
                        ->directory('imports') // opsional, untuk merapikan
                        ->required()
                        ->acceptedFileTypes([
                            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                            'application/vnd.ms-excel'
                        ]),
                ])
                ->action(function (array $data) {
                    $filePath = $data['file']; // relatif ke disk (misalnya: 'imports/xxx.xlsx')

                    if (!Storage::disk('local')->exists($filePath)) {
                        Notification::make()
                            ->title('File not found.')
                            ->danger()
                            ->send();
                        return;
                    }

                    // Dapatkan path lengkap untuk keperluan import
                    $fullPath = Storage::disk('local')->path($filePath);

                    // Lakukan import
                    static::handleExcelImport($fullPath, $filePath);

                    // Hapus file
                    try {
                        Storage::disk('local')->delete($filePath);
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Failed to delete file: ' . $e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('export')
                ->label('Export Data')
                ->icon('heroicon-o-document-arrow-up')
                ->color('primary')
                ->action(fn() => $this->exportData()),
        ];
    }

    protected function handleExcelImport(string $fullPath, string $filePath): void
    {
        try {
            Excel::import(new ProductImport, $filePath, 'local'); 
            Notification::make()
                ->title('Import successful.')
                ->success()
                ->send();
        } catch (\Throwable $e) {
            Notification::make()
                ->title('Import failed' . $e)
                ->danger()
                ->send();
        }
    }

    public function exportData()
    {
        return Excel::download(new ReportsProductsExport, 'products_' . now()->format('Ymd_His') . '.xlsx');
    }
}
