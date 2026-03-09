<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReportResource\Pages;
use App\Models\Sale;
use Carbon\Carbon;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Tables;

class ReportResource extends Resource
{
    protected static ?string $model = Sale::class;
    protected static ?string $navigationLabel = 'Payment Reports';
    protected static ?string $navigationGroup = 'Shop Management';
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->label('Tanggal')->sortable(),
                Tables\Columns\TextColumn::make('customer_name')->label('Pelanggan')->sortable(),
                Tables\Columns\TextColumn::make('total_amount')->label('Total')->money('IDR'),
                Tables\Columns\TextColumn::make('payment')->label('Pembayaran')->money('IDR'),
                Tables\Columns\TextColumn::make('change')->label('Kembalian')->money('IDR'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('periode')
                    ->label('Filter Periode')
                    ->options([
                        'day' => 'Hari Ini',
                        'week' => 'Minggu Ini',
                        'month' => 'Bulan Ini',
                        'year' => 'Tahun Ini',
                    ])
                    ->query(function ($query, $data) {
                        $startDate = null;
                        $endDate = Carbon::now();

                        switch ($data['value'] ?? null) {
                            case 'day':
                                $startDate = Carbon::now()->startOfDay();
                                break;
                            case 'week':
                                $startDate = Carbon::now()->startOfWeek();
                                break;
                            case 'month':
                                $startDate = Carbon::now()->startOfMonth();
                                break;
                            case 'year':
                                $startDate = Carbon::now()->startOfYear();
                                break;
                        }

                        return $startDate ? $query->whereBetween('date', [$startDate, $endDate]) : $query;
                    }),
            ])
            ->actions([
                Tables\Actions\Action::make('Cetak PDF')
                    ->label('Cetak PDF')
                    ->url(fn () => route('report.pdf'))
                    ->icon('heroicon-o-printer')
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReports::route('/'),
        ];
    }
}
