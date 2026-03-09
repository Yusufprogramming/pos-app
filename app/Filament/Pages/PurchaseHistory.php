<?php

namespace App\Filament\Pages;

use App\Filament\Reports\Imports\SalesImport;
use App\Filament\Reports\SalesExport as ReportsSalesExport;
use App\Filament\Reports\SalesImport as ReportsSalesImport;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Sale;
use App\Reports\SalesExport;
use Filament\Pages\Page;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables;
use Filament\Tables\Actions\BulkActionGroup;
use Barryvdh\DomPDF\Facade\Pdf as PDF;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\BulkAction;
use Filament\Pages\Actions\Action;
use Filament\Tables\Actions\DeleteBulkAction;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Response;
use Filament\Forms\Components\FileUpload;
use App\Reports\Imports\SalesImport as ImportsSalesImport;
use Carbon\Carbon;
use Filament\Forms\Components\Fieldset;
use Filament\Forms\Components\View;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Filament\Tables\Actions\ActionGroup;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class PurchaseHistory extends Page implements HasTable
{
    use InteractsWithTable;

    protected static ?int $navigationSort = 3;
    protected static ?string $navigationLabel = 'History';
    protected static ?string $navigationGroup = 'Shop Management';
    protected static ?string $navigationIcon = 'heroicon-o-newspaper';
    protected static string $view = 'livewire.purchase-history';

    // public function getTabs(): array
    // {
    //     return [
    //         'All' => Tab::make(),
    //         'This Week' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>', now()->subWeek()))
    //             ->badge(Sale::where('created_at', '>', now()->subWeek())->count()),

    //         'This Month' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>', now()->subMonth()))
    //             ->badge(Sale::where('created_at', '>', now()->subMonth())->count()),

    //         'This Year' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>', now()->subYear()))
    //             ->badge(Sale::where('created_at', '>', now()->subYear())->count()),
    //     ];
    // }

    // public function getTabs(): array
    // {
    //     // Ambil data sekali untuk semua tab
    //     $sales = Sale::select('created_at')->get();

    //     // Hitung jumlah transaksi per kategori di PHP (lebih hemat query)
    //     $now = now();
    //     $weeklyCount = $sales->where('created_at', '>', $now->subWeek())->count();
    //     $monthlyCount = $sales->where('created_at', '>', $now->subMonth())->count();
    //     $yearlyCount = $sales->where('created_at', '>', $now->subYear())->count();

    //     return [
    //         'All' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query), // Pastikan semua data ditampilkan

    //         'This Week' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>', now()->subWeek()))
    //             ->badge($weeklyCount),

    //         'This Month' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>', now()->subMonth()))
    //             ->badge($monthlyCount),

    //         'This Year' => Tab::make()
    //             ->modifyQueryUsing(fn(Builder $query) => $query->where('created_at', '>', now()->subYear()))
    //             ->badge($yearlyCount),
    //     ];
    // }

    protected function getHeaderActions(): array
    {
        return [

            Action::make('download_pdf')
                ->label('Report')
                ->icon('heroicon-o-document')
                ->modalSubmitActionLabel('Download')
                ->color('danger')
                ->form([
                    Select::make('period')
                        ->label('Select Period')
                        ->options([
                            'day' => 'Day',
                            'week' => 'Week',
                            'month' => 'Month',
                            'year' => 'Year',
                        ])
                        ->required()
                        ->reactive(),

                    Fieldset::make('Preview')
                        ->schema(fn($get) => [
                            View::make('components.sales_report_table')
                                ->visible(filled($get('period')))
                                ->viewData([
                                    'period' => $get('period'),
                                    'sales' => filled($get('period'))
                                        ? (new \App\Filament\Reports\SalesReportService)->getSalesData($get('period'))
                                        : null,
                                ])
                                ->columnSpanFull(),
                        ])
                        ->visible(fn($get) => filled($get('period'))),
                ])
                ->action(function (array $data) {
                    $period = $data['period'];
                    $sales = (new \App\Filament\Reports\SalesReportService)->getSalesData($data['period']);

                    $pdf = PDF::loadView('components.sales_report', compact('sales', 'period'));

                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->output();
                    }, "sales_report_{$period}.pdf");
                }),

            Action::make('backup_sql')
                ->label('Backup')
                ->icon('heroicon-o-cloud-arrow-down')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Create Database Backup?')
                ->modalDescription('The db-kasir database backup file will be downloaded immediately.')
                ->action(function () {
                    $dbName = 'db-kasir';
                    $dbUser = config('database.connections.mysql.username');
                    $dbPass = config('database.connections.mysql.password');

                    // Laragon path to mysqldump
                    $mysqldump = 'C:/laragon/bin/mysql/mysql-8.0.30-winx64/bin/mysqldump.exe';

                    if (!file_exists($mysqldump)) {
                        Notification::make()
                            ->title('Backup Failed')
                            ->danger()
                            ->body('mysqldump.exe not found at specified location.')
                            ->send();
                        return;
                    }

                    $fileName = 'backup_db-kasir_' . now()->format('Ymd_His') . '.sql';
                    $filePath = storage_path("app/{$fileName}");

                    // Build the dump command
                    $command = "\"$mysqldump\" --column-statistics=0 -u{$dbUser} " .
                        ($dbPass ? "-p{$dbPass} " : "") . "{$dbName} > \"$filePath\" 2>&1";

                    exec($command, $output, $resultCode);

                    if ($resultCode !== 0 || !file_exists($filePath)) {
                        Notification::make()
                            ->title('Backup Failed')
                            ->danger()
                            ->body('mysqldump error: ' . implode("\n", $output))
                            ->send();
                        return;
                    }

                    Notification::make()
                        ->title('Backup Successful')
                        ->success()
                        ->body('Database backup completed. Your download will start shortly.')
                        ->send();

                    // Download the file and auto-delete after send
                    return response()->download($filePath)->deleteFileAfterSend();
                }),

            ActionGroup::make([
                Action::make('import')
                    ->label('Import Data')
                    ->icon('heroicon-o-document-arrow-down')
                    ->modalSubmitActionLabel('Import')
                    ->color('success')
                    ->form([
                        FileUpload::make('file')
                            ->label('Upload Excel File')
                            ->disk('local')
                            ->directory('imports')
                            ->required()
                            ->acceptedFileTypes([
                                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                'application/vnd.ms-excel'
                            ]),
                    ])
                    ->action(function (array $data) {
                        $filePath = $data['file'];
                        if (!Storage::disk('local')->exists($filePath)) {
                            Notification::make()
                                ->title('File not found.')
                                ->danger()
                                ->send();
                            return;
                        }

                        $fullPath = Storage::disk('local')->path($filePath);
                        static::handleExcelImport($fullPath, $filePath);

                        try {
                            Storage::disk('local')->delete($filePath);
                        } catch (\Throwable $e) {
                            Notification::make()
                                ->title('Failed to delete file ' . $e)
                                ->danger()
                                ->send();
                        }
                    }),

                Action::make('export')
                    ->label('Export Data')
                    ->icon('heroicon-o-document-arrow-up')
                    ->color('primary')
                    ->action(fn() => $this->exportData()),
            ])
                ->label('Import / Export') // Label untuk grup
                ->icon('heroicon-o-chevron-double-down')
                ->extraAttributes([
                    'class' => 'bg-primary-600 text-white mx-1 hover:bg-primary-700' // Ikon utama grup            
                ]),

        ];
    }

    // Notifikasi berhasil atau gagal import
    protected static function handleExcelImport(string $fullPath, string $filePath): void
    {
        try {
            $mime = \Illuminate\Support\Facades\File::mimeType($fullPath);
            $allowed = [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
            ];

            if (!in_array($mime, $allowed)) {
                throw new \Exception('Invalid file format. Please upload an Excel file (.xlsx or .xls).');
            }

            $import = new \App\Filament\Reports\SalesImport;
            \Maatwebsite\Excel\Facades\Excel::import($import, $fullPath);

            $imported = $import->getRowCount();
            $duplicates = $import->getDuplicateCount();

            \Illuminate\Support\Facades\Storage::disk('public')->delete($filePath);

            if ($imported === 0) {
                throw new \Exception("No new data imported. All rows were skipped due to duplication.");
            }

            $body = "{$imported} rows imported.";
            if ($duplicates > 0) {
                $body .= "<br>↳ {$duplicates} duplicate rows skipped.";
            }

            \Filament\Notifications\Notification::make()
                ->title('Import Successful!')
                ->body($body)
                ->success()
                ->send();
        } catch (\Exception $e) {
            \Filament\Notifications\Notification::make()
                ->title('Import Failed')
                ->body($e->getMessage())
                ->danger()
                ->send();
        }
    }


    public function exportData()
    {
        return Excel::download(new ReportsSalesExport, 'sales_report_' . now()->format('Ymd_His') . '.xlsx');
    }

    protected function getSalesData($period)
    {
        $query = Sale::with('saleDetails');

        switch ($period) {
            case 'day':
                $query->whereDate('created_at', Carbon::today());
                break;
            case 'week':
                $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
                break;
            case 'month':
                $query->whereMonth('created_at', Carbon::now()->month)
                    ->whereYear('created_at', Carbon::now()->year);
                break;
            case 'year':
                $query->whereYear('created_at', Carbon::now()->year);
                break;
        }

        Log::info($query->toSql());

        return $query->get();
    }



    protected function table(Table $table): Table
    {
        return $table
            ->query(Sale::query())
            ->columns([
                TextColumn::make('id')
                    ->label('No')
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Customer Name')
                    ->searchable(),
                TextColumn::make('total_amount')
                    ->label('Total Amount')
                    ->money('IDR'), // Format sebagai mata uang (contoh: IDR)
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime(), // Format tanggal dan waktu
            ])

            ->actions([
                Tables\Actions\Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-document')
                    ->modalHeading('Sale Details')
                    ->modalContent(fn(Sale $record) => view('components.view_nota', ['sale' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalWidth('lg'),


                Tables\Actions\Action::make('return')
                    ->label('Return')
                    ->icon('heroicon-o-pencil-square')
                    ->color('warning')
                    ->modalSubmitActionLabel('Save')
                    ->mountUsing(
                        fn(Sale $record, $form) =>
                        $form->fill([
                            'customer_name' => $record->customer_name,
                            'payment' => $record->payment,
                            'total_amount' => $record->total_amount,
                            'change' => $record->change,
                            'details' => $record->saleDetails->map(fn($detail) => [
                                'id' => $detail->id,
                                'product_id' => $detail->product_id,
                                'quantity' => $detail->quantity,
                                'price' => $detail->price,
                                'subtotal' => $detail->subtotal,
                            ])->toArray(),
                        ])
                    )
                    ->form([
                        Select::make('customer_name')
                            ->label('Customer Name')
                            ->searchable()
                            ->options(Customer::pluck('name', 'id')->toArray())
                            ->reactive(),

                        TextInput::make('payment')
                            ->label('Original Payment')
                            ->prefix('Rp ')
                            ->readOnly(),

                        Repeater::make('details')
                            ->columns(3)
                            ->label('Products')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $total = collect($state)->sum(fn($item) => (int) ($item['subtotal'] ?? 0));
                                $set('total_amount', $total);
                            })
                            ->schema([
                                Hidden::make('id'),

                                Select::make('product_id')
                                    ->label('Product')
                                    ->searchable()
                                    ->options(Product::pluck('name', 'id')->toArray())
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, $get) {
                                        $product = Product::find($state);
                                        if ($product) {
                                            $set('price', $product->price);
                                            $quantity = (int) $get('quantity') ?: 1;
                                            $set('subtotal', $product->price * $quantity);
                                        } else {
                                            $set('price', 0);
                                            $set('subtotal', 0);
                                        }
                                    }),

                                TextInput::make('quantity')
                                    ->numeric()
                                    ->label('Quantity')
                                    ->default(1)
                                    ->reactive()
                                    ->afterStateUpdated(function ($state, callable $set, $get) {
                                        $price = (int) $get('price') ?: 0;
                                        $subtotal = $price * (int) $state;
                                        $set('subtotal', $subtotal);

                                        $total = collect($get('../../details'))->sum(fn($item) => (int) ($item['subtotal'] ?? 0));
                                        $set('../../total_amount', $total);
                                    })
                                    ->required(),

                                TextInput::make('price')
                                    ->numeric()
                                    ->label('Price')
                                    ->prefix('Rp ')
                                    ->readOnly()
                                    ->default(0),

                                TextInput::make('subtotal')
                                    ->numeric()
                                    ->label('Subtotal')
                                    ->prefix('Rp ')
                                    ->readOnly()
                                    ->default(0),
                            ]),

                        TextInput::make('total_amount')
                            ->label('Total Amount After Return')
                            ->prefix('Rp ')
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set, $get) {
                                $payment = (int) $get('payment') ?: 0;
                                $cashReturn = $payment - $state;
                                $set('change', $cashReturn > 0 ? $cashReturn : 0);
                            }),

                        TextInput::make('change')
                            ->label('Cash Returned to Customer')
                            ->prefix('Rp ')
                            ->readOnly()
                            ->default(0),
                    ])
                    ->modalHeading('Process Return (Nota)')
                    ->action(function (array $data, Sale $record) {
                        // Hitung pengembalian uang
                        $payment = $data['payment'] ?? 0;
                        $totalAmount = $data['total_amount'];
                        $cashReturn = $payment - $totalAmount;

                        // Update sale
                        $record->update([
                            'customer_name' => $data['customer_name'],
                            'total_amount' => $totalAmount,
                            'change' => $cashReturn > 0 ? $cashReturn : 0,
                        ]);

                        // Update sale details
                        foreach ($data['details'] as $detailData) {
                            $product = Product::find($detailData['product_id']);

                            if (!empty($detailData['id'])) {
                                $detail = \App\Models\SaleDetail::find($detailData['id']);
                                if ($detail) {
                                    $detail->update([
                                        'product_id' => $detailData['product_id'],
                                        'product_name' => $product?->name ?? '-',
                                        'quantity' => $detailData['quantity'],
                                        'price' => $detailData['price'],
                                        'subtotal' => $detailData['quantity'] * $detailData['price'],
                                    ]);
                                }
                            } else {
                                \App\Models\SaleDetail::create([
                                    'sale_id' => $record->id,
                                    'product_id' => $detailData['product_id'],
                                    'product_name' => $product?->name ?? '-',
                                    'quantity' => $detailData['quantity'],
                                    'price' => $detailData['price'],
                                    'subtotal' => $detailData['quantity'] * $detailData['price'],
                                ]);
                            }
                        }
                    }),


                Tables\Actions\Action::make('download_pdf')
                    ->label('Download Nota')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->button()
                    ->color('primary')
                    ->action(function (Sale $record) {
                        $pdf = PDF::loadView('components.nota', ['sale' => $record])
                            ->setPaper('a4', 'portrait'); // Ubah ukuran kertas ke A4 dan orientasi portrait

                        return response()->streamDownload(
                            fn() => print($pdf->output()),
                            'nota_' . $record->id . '.pdf'
                        );
                    }),

            ])
            ->bulkActions([
                BulkActionGroup::make([
                    BulkAction::make('deleteTransaction')
                        ->label('Delete Transaction')
                        ->color('danger')
                        ->icon('heroicon-o-trash')
                        ->action(function ($records) {
                            try {
                                $records->load('saleDetails'); // Avoid N+1 queries

                                foreach ($records as $sale) {
                                    foreach ($sale->saleDetails as $detail) {
                                        \App\Models\Product::where('id', $detail->product_id)
                                            ->increment('quantity', $detail->quantity);
                                    }

                                    $sale->delete(); // Details will be deleted due to cascadeOnDelete
                                }

                                Notification::make()
                                    ->title(count($records) .  ' transaction deleted successfully')
                                    ->success()
                                    ->send();
                            } catch (\Throwable $e) {
                                Notification::make()
                                    ->title('Failed to delete transaction')
                                    ->danger()
                                    ->send();
                            }
                        })
                        ->requiresConfirmation()
                        ->modalHeading('Are you sure you want to delete this transaction?'),
                ]),
            ]);
    }
}
