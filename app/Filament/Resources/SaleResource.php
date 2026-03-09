<?php

// namespace App\Filament\Resources;

// use App\Filament\Resources\SaleResource\Pages;
// use App\Filament\Resources\SaleResource\RelationManagers;
// use App\Livewire\Pos;
// use App\Models\Customer;
// use App\Models\Product;
// use App\Models\Sale;
// use Filament\Forms;
// use Filament\Forms\Components\Repeater;
// use Filament\Forms\Form;
// use Filament\Forms\Get;
// use Filament\Forms\Set;
// use Filament\Notifications\Notification;
// use Filament\Resources\Resource;
// use Filament\Support\RawJs;
// use Filament\Tables;
// use Filament\Tables\Table;
// use Illuminate\Database\Eloquent\Builder;
// use Illuminate\Database\Eloquent\SoftDeletingScope;

// class SaleResource extends Resource
// {
//     protected static ?string $model = Sale::class;

//     protected static ?string $navigationGroup = 'Product Manegement';

//     protected static ?string $navigationLabel = 'Orders';

//     protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

//     public static function form(Form $form): Form
//     {
//         $date = now()->format('Ymd');
//         return $form
//             //schema dulu
//             ->schema([
//                 Forms\Components\Section::make()
//                     ->columns(4)
//                     ->schema([
//                         Forms\Components\Select::make('customer_id')
//                             ->searchable()
//                             ->preload()
//                             ->relationship('customer', 'name')
//                             ->live()
//                             ->afterStateUpdated(function (Set $set, $state) {
//                                 $customer = Customer::query()->find($state);
//                                 $set('customer_name', $customer?->name);
//                             })
//                             ->createOptionForm(function () {
//                                 return CustomerResource::getCustomerFormSchema();
//                             }),
//                         Forms\Components\TextInput::make('customer_name')
//                             ->unique(ignoreRecord: true)
//                             ->required()
//                             ->maxLength(255),
//                         Forms\Components\DatePicker::make('date')
//                             ->label(__('Date'))
//                             ->native(false)
//                             ->default(now())
//                             ->live()
//                             ->afterStateUpdated(function (Set $set, $state) {
//                                 $formattedDate = \Carbon\Carbon::parse($state)->format('Ymd');
//                                 $date = \Carbon\Carbon::parse($state);
//                                 $count = Sale::whereDate('date', $date->toDateString())->count() + 1;
//                                 $set('reference', "SL_$formattedDate" . str_pad($count, 3, "0", STR_PAD_LEFT));
//                             })
//                             ->required(),
//                         Forms\Components\TextInput::make('reference')
//                             ->default(fn() => "SL_$date"  . str_pad(Sale::whereDate('date', $date)->count() + 1, 3, "0", STR_PAD_LEFT))
//                             ->unique(ignoreRecord: true)
//                             ->required()
//                             ->maxLength(255),

//                         // Forms\Components\ViewField::make('product_selection')
//                         //     ->view('filament.resources.sale-resource.pages.product-selection'),

//                         Repeater::make('saleDetails')
//                             ->columns(12)
//                             ->columnSpanFull()
//                             ->label(__('Products'))
//                             ->relationship() // Menghubungkan Repeater ke relasi "saleDetails" pada model utama
//                             ->schema([
//                                 // Dropdown untuk memilih produk
//                                 Forms\Components\Select::make('product_id')
//                                     ->relationship('product', 'name') // Relasi ke model Product
//                                     ->live()
//                                     ->afterStateUpdated(function (Set $set, $state, Get $get) {
//                                         $product = Product::query()->find($state);

//                                         if ($product) {
//                                             // Update state dengan informasi produk
//                                             $set('product_name', $product->name ?? '');
//                                             $set('product_code', $product->code ?? '');
//                                             $set('unit_price', number_format($product->price, 0));

//                                             // Hitung total harga produk
//                                             $quantity = (int) str_replace(',', '', $get('quantity'));
//                                             $totalPrice = $product->price * $quantity;
//                                             $set('total_product_price', number_format($totalPrice, 0));
//                                         } else {
//                                             // Reset nilai jika produk tidak ditemukan
//                                             $set('product_name', '');
//                                             $set('product_code', '');
//                                             $set('unit_price', 0);
//                                             $set('quantity', 0);
//                                             $set('total_product_price', 0);
//                                         }
//                                     })
//                                     ->preload()
//                                     ->searchable()
//                                     ->columnSpan(3),

//                                 // Nama produk (readonly, terisi otomatis)
//                                 Forms\Components\TextInput::make('product_name')
//                                     ->required()
//                                     ->columnSpan(2)
//                                     ->readOnly(),

//                                 // Harga satuan (readonly, terisi otomatis)
//                                 Forms\Components\TextInput::make('unit_price')
//                                     ->label(__('Unit Price'))
//                                     ->prefix('Rp')
//                                     ->mask(RawJs::make('$money($input)')) // Mask dengan format ribuan
//                                     ->dehydrateStateUsing(fn(string $state): int => (int) str_replace(',', '', $state)) // Hilangkan format ribuan saat disimpan
//                                     ->required()
//                                     ->readOnly()
//                                     ->columnSpan(3),

//                                 // Jumlah produk
//                                 Forms\Components\TextInput::make('quantity')
//                                     ->numeric()
//                                     ->default(0) // Default nilai 0
//                                     ->live(debounce: 300) // Live update untuk perhitungan otomatis
//                                     ->afterStateUpdated(function (Set $set, $state, Get $get) {
//                                         // Ambil harga satuan produk
//                                         $unitPrice = (int) str_replace(',', '', $get('unit_price'));

//                                         // Hitung total harga produk
//                                         $totalPrice = $state * $unitPrice;
//                                         $set('total_product_price', number_format($totalPrice, 0));

//                                         // Ambil produk yang terkait
//                                         $productId = $get('product_id');
//                                         if ($productId) {
//                                             $product = Product::find($productId);

//                                             // Jika produk ada, kurangi stok berdasarkan quantity yang dibeli
//                                             if ($product) {
//                                                 $quantity = (int) $state;

//                                                 // Pastikan stok tidak kurang d ari 0
//                                                 if ($product->quantity >= $quantity) {
//                                                     $product->decrement('quantity', $quantity); // Kurangi stok
//                                                 } else {
//                                                     // Jika stok tidak cukup, bisa beri feedback atau reset quantity
//                                                     $set('quantity', 0); // Reset ke 0
//                                                     // Bisa juga beri pesan error
//                                                     session()->flash('error', 'Stok tidak cukup!');
//                                                 }
//                                             }
//                                         }
//                                     })
//                                     ->required()
//                                     ->columnSpan(1),


//                                 // Total harga (readonly, dihitung otomatis)
//                                 Forms\Components\TextInput::make('total_product_price')
//                                     ->label(__('Total Price'))
//                                     ->prefix('Rp')
//                                     ->mask(RawJs::make('$money($input)')) // Mask dengan format ribuan
//                                     ->dehydrateStateUsing(fn(string $state): int => (int) str_replace(',', '', $state)) // Hilangkan format ribuan saat disimpan
//                                     ->required()
//                                     ->readOnly()
//                                     ->columnSpan(3),

//                                 // Kode produk (disembunyikan, terisi otomatis)
//                                 Forms\Components\Hidden::make('product_code')
//                                     ->dehydrated(true)
//                                     ->required(),
//                             ])
//                             ->afterStateUpdated(function (Set $set, $state) {
//                                 // Hitung total_amount dari semua total_product_price
//                                 $totalAmount = collect($state)->sum(fn($item) => (int) str_replace(',', '', $item['total_product_price'] ?? 0));
//                                 $set('total_amount', number_format($totalAmount, 0));
//                             }),
//                     ]),

//                 Forms\Components\Section::make()
//                     ->heading(__('Total Detail'))
//                     ->columns(3)
//                     ->schema([
//                         Forms\Components\TextInput::make('total_amount')
//                             ->label(__('Sub Total'))
//                             ->prefix('Rp')
//                             ->dehydrateStateUsing(fn(string $state): string => (int) str_replace(',', '', $state))
//                             ->readOnly()
//                             ->required(),
//                         Forms\Components\TextInput::make('discount')
//                             ->label(__('Discount (%)'))
//                             ->default(0)
//                             ->suffix('%')
//                             ->numeric()
//                             ->live(debounce: 300)
//                             ->afterStateUpdated(function (Set $set, $state, Get $get) {
//                                 $totalAmount = (int) str_replace(',', '', $get('total_amount') ?? 0);
//                                 $discountPercentage = (float) $state; // Ambil nilai diskon dalam persentase
//                                 $discountAmount = ($discountPercentage / 100) * $totalAmount; // Hitung jumlah diskon
//                                 $netTotal = max(0, $totalAmount - $discountAmount); // Hitung net total
//                                 $set('net_total', number_format($netTotal, 0)); // Set nilai net total
//                             })
//                             ->required(),
//                         Forms\Components\TextInput::make('net_total')
//                             ->label(__('Net Total'))
//                             ->prefix('Rp')
//                             ->dehydrateStateUsing(fn(string $state): string => (int) str_replace(',', '', $state))
//                             ->readOnly()
//                             ->required(),

//                         Forms\Components\TextInput::make('cash_received')
//                             ->label(__('Cash Received'))
//                             ->prefix('Rp')
//                             ->mask(RawJs::make('$money($input)')) // Format angka
//                             ->dehydrateStateUsing(fn(string $state): int => (int) str_replace(',', '', $state)) // Hapus koma sebelum simpan
//                             ->live(debounce: 300)
//                             ->afterStateUpdated(function (Set $set, $state, Get $get) {
//                                 $cashReceived = (int) str_replace(',', '', $state ?? '0');
//                                 $netTotal = (int) str_replace(',', '', $get('net_total') ?? '0');
//                                 $change = max(0, $cashReceived - $netTotal); // Pastikan kembalian tidak negatif
//                                 $set('change', number_format($change, 0));
//                             })
//                             ->required(),

//                         Forms\Components\TextInput::make('change')
//                             ->label(__('Change'))
//                             ->prefix('Rp')
//                             ->dehydrateStateUsing(fn(string $state): int => (int) str_replace(',', '', $state))
//                             ->readOnly()
//                             ->required(),
//                     ]),
//             ]);
//     }

//     // ->columns([
//     //     Tables\Columns\TextColumn::make('customer.name')
//     //         ->numeric()
//     //         ->sortable(),
//     //     Tables\Columns\TextColumn::make('date')
//     //         ->date()
//     //         ->sortable(),
//     //     Tables\Columns\TextColumn::make('reference')
//     //         ->searchable(),
//     //     Tables\Columns\TextColumn::make('created_at')
//     //         ->dateTime()
//     //         ->sortable()
//     //         ->toggleable(isToggledHiddenByDefault: true),
//     //     Tables\Columns\TextColumn::make('updated_at')
//     //         ->dateTime()
//     //         ->sortable()
//     //         ->toggleable(isToggledHiddenByDefault: true),
//     // ])
//     public static function table(Table $table): Table
//     {
//         return $table
//             ->columns([
//                 Tables\Columns\TextColumn::make('customer.name')
//                     ->numeric()
//                     ->sortable(),
//                 Tables\Columns\TextColumn::make('date')
//                     ->date()
//                     ->sortable(),
//                 Tables\Columns\TextColumn::make('reference')
//                     ->searchable(),
//                 Tables\Columns\TextColumn::make('created_at')
//                     ->dateTime()
//                     ->sortable()
//                     ->toggleable(isToggledHiddenByDefault: true),
//                 Tables\Columns\TextColumn::make('updated_at')
//                     ->dateTime()
//                     ->sortable()
//                     ->toggleable(isToggledHiddenByDefault: true),
//             ])
//             ->filters([
//                 //
//             ])
//             ->actions([
//                 Tables\Actions\EditAction::make(),
//                 Tables\Actions\ViewAction::make("view_invoice")
//                     ->label(__("View Invoice"))
//                     ->icon('heroicon-o-document')
//                     ->url(fn($record) => self::getUrl("invoice", ['record' => $record->id])),
//             ])
//             ->bulkActions([
//                 Tables\Actions\BulkActionGroup::make([
//                     Tables\Actions\DeleteBulkAction::make(),
//                 ]),
//             ]);
//     }

//     // public static function table(Table $table): Table
//     // {
//     //     return $table
//     //         ->columns([
//     //             Tables\Columns\Layout\Grid::make()
//     //                 ->columns(1)
//     //                 ->schema([
//     //                     Tables\Columns\ImageColumn::make('image')
//     //                         ->label('')
//     //                         ->height(200)
//     //                         ->extraImgAttributes(['class' => 'object-cover w-full rounded-t-xl']),

//     //                     Tables\Columns\TextColumn::make('name')
//     //                         ->weight('bold')
//     //                         ->size('lg')
//     //                         ->extraAttributes(['class' => 'mt-2']),

//     //                     Tables\Columns\TextColumn::make('category.name')
//     //                         ->label('Category'),

//     //                     Tables\Columns\TextColumn::make('price')
//     //                         ->money('IDR')
//     //                         ->extraAttributes(['class' => 'font-bold text-primary-600']),

//     //                     Tables\Columns\TextColumn::make('quantity')
//     //                         ->label('Stock')
//     //                         ->suffix(' unit')
//     //                         ->extraAttributes(['class' => 'mt-6']),
//     //                 ])
//     //         ])
//     //         ->contentGrid([
//     //             'md' => 2,
//     //             'lg' => 3,
//     //         ])
//     //         ->actions([
//     //             Tables\Actions\Action::make('addToCart')
//     //                 ->label('Add to Cart')
//     //                 ->button()
//     //                 ->color('primary')
//     //                 ->icon('heroicon-o-shopping-cart')
//     //                 ->action(fn(Product $record) => self::addToCart($record)),
//     //         ])
//     //         ->bulkActions([
//     //             Tables\Actions\BulkActionGroup::make([
//     //                 Tables\Actions\DeleteBulkAction::make(),
//     //             ]),
//     //         ]);
//     // }

//     /**
//      * Function untuk menambahkan produk ke dalam keranjang
//      */
//     // public static function addToCart(Product $product)
//     // {
//     //     // Simpan ke session atau database sesuai kebutuhan
//     //     session()->push('cart', [
//     //         'id' => $product->id,
//     //         'name' => $product->name,
//     //         'price' => $product->price,
//     //         'quantity' => 1,
//     //     ]);

//     //     // Notifikasi sukses
//     //     Notification::make()
//     //         ->title('Product added to cart!')
//     //         ->success()
//     //         ->send();
//     // }


//     public static function getRelations(): array
//     {
//         return [
//             //
//         ];
//     }

//     public static function getPages(): array
//     {
//         return [
//             'index' => Pages\ListSales::route('/'),
//             'create' => Pages\CreateSale::route('/create'),
//             'edit' => Pages\EditSale::route('/{record}/edit'),
//             'invoice' => Pages\Invoice::route('/{record}/invoice'),
//         ];
//     }
// }
