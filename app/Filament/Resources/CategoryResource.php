<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategoryResource\Pages;
use App\Filament\Resources\CategoryResource\RelationManagers;
use App\Models\Category;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Notifications\Notification;

class CategoryResource extends Resource
{
    protected static ?string $model = Category::class;

    protected static ?string $navigationGroup = 'Product Manegement';

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    public static function getCategoryForm()
    {
        // Langsung return Section component, bukan array
        return Forms\Components\Section::make('Category Products')
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->default(fn() => "CA_" . str_pad(Category::query()->count('*') + 1, 2, "0", STR_PAD_LEFT))
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('name')
                    ->unique(ignoreRecord: true)
                    ->required()
                    ->maxLength(255),
            ])
            ->columns(2);
    }


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                self::getCategoryForm()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->before(function ($records, $action) {
                        foreach ($records as $category) {
                            if ($category->products()->exists()) {
                                Notification::make()
                                    ->title('Deletion Failed')
                                    ->body("The category '{$category->name}' has related products and cannot be deleted.")
                                    ->danger()
                                    ->send();
                
                                $action->cancel(); // Gracefully stop the delete process
                                break; // Exit the loop early since we're canceling already
                            }
                        }
                    }),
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
            'index' => Pages\ListCategories::route('/'),
        ];
    }
}
