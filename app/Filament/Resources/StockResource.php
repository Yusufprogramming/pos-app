<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StockResource\Pages;
use App\Filament\Resources\StockResource\RelationManagers;
use App\Models\Product;
use App\Models\Stock;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $pluralLabel = 'Stocks';

    protected static ?string $label = 'Stock';

    protected static ?string $slug = 'stocks';

    protected static ?string $navigationLabel = 'Stocks';

    protected static ?string $navigationGroup = 'Product Manegement';

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->label('Quantity')
                    ->default(0),


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Product Name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('quantity')
                    ->label('Quantity')
                    ->sortable()
                    ->alignCenter(),
                // Tables\Columns\TextInputColumn::make('quantity')
                //     ->label('Quantity')
                //     ->numeric()
                //     ->relationship('product', 'quantity')
                //     ->sortable()
                //     ->searchable()
                //     ->rules(['required', 'max:255']),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\Action::make('Plus')
                    ->label(null)
                    ->tooltip('Plus Stock')
                    ->button()
                    ->color('success')
                    ->icon('heroicon-o-plus')
                    ->requiresConfirmation()
                    ->modalHeading('Confirm Add Stock')
                    ->modalSubheading('Enter the quantity you want to add.')
                    ->form([
                        Forms\Components\TextInput::make('quantity')
                            ->label('Quantity')
                            ->numeric()
                            ->required()
                            ->minValue(1),
                    ])
                    ->modalButton('Plus')
                    ->action(function (array $data, \App\Models\Product $record) {
                        $record->increment('quantity', $data['quantity']);
                        Notification::make()
                            ->title('Stock Successfully Added')
                            ->success()
                            ->send();
                    }),
            
                Tables\Actions\Action::make('Minus')
                    ->label(null)
                    ->tooltip('Minus Stock')
                    ->button()
                    ->color('danger')
                    ->icon('heroicon-o-minus')
                    ->requiresConfirmation()
                    ->modalHeading('Confirm Reduce Stock')
                    ->modalSubheading('Enter the quantity you want to reduce.')
                    ->form([
                        Forms\Components\TextInput::make('quantity')
                            ->label('Quantity')
                            ->numeric()
                            ->required()
                            ->minValue(1),
                    ])
                    ->modalButton('Minus')
                    ->action(function (array $data, \App\Models\Product $record) {
                        if ($record->quantity >= $data['quantity']) {
                            $record->decrement('quantity', $data['quantity']);
                            Notification::make()
                                ->title('Successfully Reduced Stock')
                                ->success()
                                ->send();
                        } else {
                            Notification::make()
                                ->title('Stock cannot be reduced below zero')
                                ->danger()
                                ->send();
                        }
                    }),
            ])            
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStocks::route('/'),
            'edit' => Pages\EditStock::route('/{record}/edit'),
        ];
    }
}
