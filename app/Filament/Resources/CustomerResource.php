<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use App\Models\District;
use App\Models\Regency;
use App\Models\Village;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    public static function getNavigationLabel(): string
    {
        return __("Customers");
    }

    protected static ?string $navigationGroup = 'Users Management';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function form(Form $form): Form
    {
        return $form
            ->schema(
                self::getCustomerFormSchema()
            );
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    Tables\Columns\TextColumn::make('name')
                        ->weight(FontWeight::Bold)
                        ->sortable()
                        ->searchable(),
                    Stack::make([
                        Tables\Columns\TextColumn::make('phone')
                            ->sortable()
                            ->searchable()
                            ->icon('heroicon-m-phone'),
                        Tables\Columns\TextColumn::make('email')
                            ->sortable()
                            ->searchable()
                            ->icon('heroicon-m-envelope'),
                    ]),
                    Tables\Columns\TextColumn::make('point')
                        ->sortable()
                        ->icon('heroicon-m-star')
                        ->searchable(),
                    // Tables\Columns\TextColumn::make('address')
                    //     ->searchable()
                    //     ->icon('heroicon-m-map-pin')
                    //     ->limit(50),
                ])
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'view' => Pages\ViewCustomer::route('/{record}'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }

    public static function getCustomerFormSchema(): array
    {
        return [
            Forms\Components\Section::make('Company Information')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->maxLength(100),
                    Forms\Components\TextInput::make('email')
                        ->email()
                        ->required()
                        ->maxLength(100),
                    Forms\Components\TextInput::make('phone')
                        ->tel()
                        ->required()
                        ->maxLength(20),
                ])
                ->columns(3),
            Forms\Components\Section::make('Company Address')
                ->schema([
                    Forms\Components\TextInput::make('address')
                        ->required()
                        ->maxLength(100)
                        ->columnSpanFull(),
                    Forms\Components\Select::make('province_id')
                        ->relationship('province', 'name')
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('regency_id', null);
                            $set('district_id', null);
                            $set('village_id', null);
                        })
                        ->required(),
                    Forms\Components\Select::make('regency_id')
                        ->options(fn(Get $get) => Regency::query()->where('province_id', $get('province_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('district_id', null);
                            $set('village_id', null);
                        })
                        ->required(),
                    Forms\Components\Select::make('district_id')
                        ->options(fn(Get $get) => District::query()->where('regency_id', $get('regency_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(function (Set $set) {
                            $set('village_id', null);
                        })
                        ->required(),
                    Forms\Components\Select::make('village_id')
                        ->options(fn(Get $get) => Village::query()->where('district_id', $get('district_id'))->pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->required(),
                ])
                ->columns(2)
        ];
    }
}
