<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DiscountEventResource\Pages;
use App\Filament\Resources\DiscountEventResource\RelationManagers;
use App\Models\DiscountEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DiscountEventResource extends Resource
{
    protected static ?int $navigationSort = 1;

    protected static ?string $model = DiscountEvent::class;

    protected static ?string $navigationGroup = 'Shop Management';

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                ->label(__('Name'))
                ->maxLength(255)
                ->required(),
                Forms\Components\TextInput::make('discount_percentage')
                ->label(__('Discount'))
                ->suffix('%')
                ->numeric()
                ->minValue(1)
                ->maxValue(100)
                ->required(),
                Forms\Components\DatePicker::make('start_date')
                ->label(__('Start Date'))
                ->required(),
                Forms\Components\DatePicker::make('end_date')
                ->label(__('End Date'))
                ->required(),
                Forms\Components\Toggle::make('is_active')
                ->label(__('Activate discount'))
                ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                ->searchable(),
                Tables\Columns\TextColumn::make('discount_percentage')
                ->suffix('%'),
                Tables\Columns\TextColumn::make('start_date')
                ->date(),
                Tables\Columns\TextColumn::make('end_date')
                ->date(),
                Tables\Columns\ToggleColumn::make('is_active') 
                ->label('Active')
                ->sortable()
                ->afterStateUpdated(fn ($record) => $record->save()),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListDiscountEvents::route('/'),
            'edit' => Pages\EditDiscountEvent::route('/{record}/edit'),
        ];
    }
}
