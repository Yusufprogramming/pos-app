<?php

namespace App\Livewire;

use Filament\Forms\Components\Select;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;
use Livewire\Component;
use App\Models\Product;

class ProductSelect extends Component implements HasForms
{
    use InteractsWithForms;

    public $productId;

    protected function getFormSchema(): array
    {
        return [
            Select::make('productId')
                ->label('')
                ->prefixIcon('heroicon-o-magnifying-glass') // Menambahkan ikon pencarian
                ->searchable()
                ->options(Product::orderBy('name', 'asc')
                  ->limit(0)
                  ->pluck('name', 'id')
                  ->toArray()) // Ambil semua produk sejak awal
                ->getSearchResultsUsing(
                    fn(string $search) =>
                    Product::where('name', 'like', "%{$search}%")
                        ->orderBy('name', 'asc')
                        ->limit(2)
                        ->pluck('name', 'id')
                        ->toArray()
                )
                ->live()
                ->preload(),
        ];
    }
    
    public function updatedProductId($value)
    {
        $this->dispatch('productSelected', $value);
    }
    

    public function render()
    {
        return view('livewire.product-select');
    }
}
