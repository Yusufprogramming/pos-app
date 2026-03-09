<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $pluralLabel = 'Users';

    protected static ?string $label = 'User';

    protected static ?string $slug = 'users';

    public static function getNavigationLabel(): string
    {
        return __("Users");
    }

    protected static ?string $navigationGroup = 'Users Management';

    public static function form(Forms\Form $form): Forms\Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('User Information')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('email')
                            ->required()
                            ->email()
                            ->unique(ignoreRecord: true),

                        Forms\Components\TextInput::make('password')
                            ->password()
                            ->required(fn($context) => $context === 'create')
                            ->dehydrateStateUsing(fn($state) => $state ? Hash::make($state) : null)
                            ->dehydrated(fn($state) => filled($state))
                            ->maxLength(255),

                        Forms\Components\Select::make('role')
                            ->options([
                                'admin' => 'Admin',
                                'petugas' => 'Petugas',
                                'user' => 'User',
                            ])
                            ->required(),
                    ]),
            ]);
    }

    // ->columns([
    //     Tables\Columns\Layout\Grid::make()
    //         ->columns(1)
    //         ->schema([
    //             Tables\Columns\Layout\Split::make([
    //                 Tables\Columns\Layout\Grid::make()
    //                     ->columns(1)
    //                     ->schema([
    //                         Tables\Columns\ImageColumn::make('profile_name')
    //                             ->height(150)
    //                             ->width(120)
    //                             ->extraAttributes([
    //                                 'class' => 'rounded-md',
    //                             ]),
    //                     ])
    //                     ->grow(false),
    //                 Tables\Columns\Layout\Split::make([
    //                     Tables\Columns\TextColumn::make('email')
    //                         ->weight(FontWeight::Medium)
    //                         ->sortable()
    //                         ->searchable(),
    //                     Tables\Columns\TextColumn::make('role')
    //                         ->sortable(),
    //                     Tables\Columns\TextColumn::make('created_at')
    //                         ->label('Created')
    //                         ->dateTime('d-m-Y H:i'),
    //                 ])

    //             ])
    //         ])
    // ])

    public static function table(Table $table): Table
    {
        return $table

            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextInputColumn::make('email')
                    ->sortable()
                    ->searchable()
                    ->rules(['required', 'max:255']),
                Tables\Columns\TextColumn::make('role')
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d-m-Y H:i'),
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
            'index' => Pages\ListUsers::route('/'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
