<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use App\Models\Category;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\View;
use Filament\Forms\Components\Section;
use Filament\Forms\Form;
use Livewire\Attributes\Computed;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    // protected static string $view = 'filament.resources.sale-resource.pages.product-selection';

   
}

    // Move properties to the top
//     public $selectedCategory = null;
//     public $cart = [];
//     public $discount = 0;
//     public $payment = 0;

//     public function mount(): void
//     {
//         parent::mount();
//         $this->cart = session('cart', []);
//     }

//     public function form(Form $form): Form
//     {
//         return $form
//             ->schema([
//                 Section::make('Point of Sale')
//                     ->schema([
//                         View::make('livewire.pos')
//                             ->viewData([
//                                 'categories' => Category::all(),
//                                 'products' => $this->getProducts(),
//                                 'selectedCategory' => $this->selectedCategory
//                             ])
//                     ])
//                     ->columnSpan('full')
//             ]);
//     }

//     #[Computed]
//     public function getProducts()
//     {
//         return Product::when($this->selectedCategory, function ($query) {
//             return $query->where('category_id', $this->selectedCategory);
//         })->get();
//     }

//     protected function mutateFormDataBeforeCreate(array $data): array
//     {
//         $data['user_id'] = Auth::id();
        
//         // Get cart data from session
//         $cart = session('cart', []);
        
//         // Add cart items to sale data
//         $data['items'] = collect($cart)->map(function ($item) {
//             return [
//                 'product_id' => $item['id'],
//                 'quantity' => $item['quantity'],
//                 'price' => $item['price'],
//             ];
//         })->values()->toArray();
        
//         // Add payment details
//         $data['subtotal'] = $this->getSubtotalProperty();
//         $data['discount'] = $this->discount;
//         $data['discount_amount'] = $this->getDiscountAmountProperty();
//         $data['net_total'] = $this->getNetTotalProperty();
//         $data['payment'] = $this->payment;
//         $data['change'] = $this->getChangeProperty();
        
//         return $data;
//     }

//     public function getSubtotalProperty()
//     {
//         return collect($this->cart)->sum(fn($item) => $item['price'] * $item['quantity']);
//     }

//     public function getDiscountAmountProperty()
//     {
//         return $this->subtotal * ($this->discount / 100);
//     }

//     public function getNetTotalProperty()
//     {
//         return $this->subtotal - $this->discountAmount;
//     }

//     public function getChangeProperty()
//     {
//         return max(0, $this->payment - $this->netTotal);
//     }
//  }