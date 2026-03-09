<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Filament\Forms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Concerns\InteractsWithForms;

class ScanBarcode extends Component implements HasForms
{
    use InteractsWithForms;

    public $barcodeSearch;  // Ganti nama dari $barcode menjadi $barcodeSearch

    public function updatedBarcodeSearch($value)  // Sesuaikan nama method menjadi updatedBarcodeSearch
    {
        $product = Product::where('code', $value)->first();
    
        if ($product) {
            // Kirim event ke komponen Shop untuk tambah ke keranjang
            $this->dispatch('productSelectedByBarcode', id: $product->id);
        }
    
        $this->barcodeSearch = ''; // Reset field setelah input
    }

    public function render()
    {
        return view('livewire.scan-barcode');
    }

    protected function getFormSchema(): array
    {
        return [
            Forms\Components\TextInput::make('barcodeSearch')  // Ganti $barcode menjadi $barcodeSearch
                ->label('Scan Barcode')
                ->placeholder('Scan barcode produk...')
                ->autofocus()
                ->extraInputAttributes(['autocomplete' => 'off'])
                ->when($this->barcodeSearch, function ($query) {  // Ganti penggunaan $search dengan $barcodeSearch
                    return $query->where(function ($q) {
                        $q->where('name', 'like', '%' . $this->barcodeSearch . '%')
                          ->orWhere('code', 'like', '%' . $this->barcodeSearch . '%'); 
                    });
                })
                ->columnSpan(1),
        ];
    }
}
