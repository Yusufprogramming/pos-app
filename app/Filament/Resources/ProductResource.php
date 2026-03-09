<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Tabs;
use Illuminate\Support\Facades\Storage;


class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationGroup = 'Product Manegement';

    protected static ?string $navigationIcon = 'heroicon-o-gift';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Tabs::make('Tabs')
                    ->columnSpanFull()
                    ->tabs([
                        Tabs\Tab::make('Category Products')
                            ->columns(2)
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->directory('public/product') // Folder di dalam storage/app/public/
                                    ->image()
                                    ->required()
                                    ->columnSpanFull(),
                                Forms\Components\TextInput::make('code')
                                    ->label('Code')
                                    ->nullable()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('name')
                                    ->label('Name')
                                    ->required()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('quantity')
                                    ->label('Quantity')
                                    ->numeric()
                                    ->required(),
                                Forms\Components\TextInput::make('quantity_alert')
                                    ->label('Quantity_alert')
                                    ->numeric()
                                    ->required(),
                            ]),
                        Tabs\Tab::make('Unit Products')
                            ->columns(3)
                            ->schema([
                                Forms\Components\TextInput::make('unit')
                                    ->label('Unit')
                                    ->helperText("Unit product : pcs , pack , dus")
                                    ->required(),
                                Forms\Components\TextInput::make('cost')
                                    ->label('Cost')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required(),
                                Forms\Components\TextInput::make('price')
                                    ->label('Price')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->required(),
                            ]),
                        Tabs\Tab::make('Type Products')
                            ->columns(2)
                            ->schema([
                                Forms\Components\Textarea::make('note')
                                    ->label('Note')
                                    ->nullable(),
                                Forms\Components\BelongsToSelect::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        Forms\Components\TextInput::make('name')
                                            ->required()
                                            ->maxLength(255)
                                    ])
                                    ->required(),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\Layout\Grid::make()
                    ->columns(1)
                    ->schema([
                        Tables\Columns\ImageColumn::make('image')
                            ->label('')
                            ->height(200)
                            ->extraImgAttributes(['class' => 'object-cover w-full rounded-t-xl']),

                        Tables\Columns\TextColumn::make('name')
                            ->weight('bold')
                            ->size('lg')
                            ->extraAttributes(['class' => 'mt-2']),

                        Tables\Columns\TextColumn::make('category.name'),

                        Tables\Columns\TextColumn::make('price')
                            ->money('IDR')
                            ->extraAttributes(['class' => 'font-bold text-primary-600']),

                        Tables\Columns\TextColumn::make('quantity')
                            ->label('Stock')
                            ->suffix(' unit')
                            ->extraAttributes(['class' => 'mt-6']),

                        Tables\Columns\TextColumn::make('')
                            ->label('')
                            ->html('<button class="bg-primary-600 text-white px-4 py-2 rounded-lg hover:bg-primary-700">Details</button>')
                    ])
            ])
            ->contentGrid([
                'md' => 2,
                'lg' => 3,
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->preload()
                    ->multiple()
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                ->label('Delete')
                ->action(function ($record) {
                    // Hapus file gambar jika ada
                    if ($record->image && Storage::disk('public')->exists($record->image)) {
                        Storage::delete('public/' . $record->image);
                    }
            
                    // Hapus record produk
                    $record->delete();
                })
                ->requiresConfirmation()
                ->modalHeading('Are you sure?')
                ->modalSubheading('This will delete the product and its image file.')
                ->color('danger'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->label('Delete Selected Products')
                    ->action(function ($records) {
                        foreach ($records as $record) {
                            if ($record->image && Storage::disk('public')->exists($record->image)) {
                                Storage::disk('public')->delete($record->image);
                            }
                
                            $record->delete(); // Atau gunakan $record->forceDelete() kalau model pakai soft delete
                        }
                    })
                    ->requiresConfirmation()
                    ->modalHeading('Delete Selected Products?')
                    ->modalSubheading('This will delete all selected products and their image files.')
                    ->color('danger'),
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
            'index' => Pages\ListProducts::route('/'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }

    // public static function getScripts(): array
    // {
    //     return [
    //         parent::getScripts(),
    //         'https://path-to-your-scanner-library.js', // Jika menggunakan library eksternal
    //         <<<JS
    //         window.addEventListener('open-scanner-modal', event => {
    //             console.log('Opening scanner modal...');
    //             // Contoh: Membuka modal scanner
    //             document.getElementById('scanner-modal').showModal();
    //         });
    //         JS,
    //     ];
    // }
}
