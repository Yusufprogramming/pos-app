<?php

namespace App\Filament\Resources\ProductResource\Pages;

use App\Filament\Resources\ProductResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Livewire\Component;

class CreateProduct extends CreateRecord
{
    protected static string $resource = ProductResource::class;

    // protected $listeners = ['openScanner' => 'handleOpenScanner'];

    // public function handleOpenScanner()
    // {
    //     // Logika untuk membuka scanner
    //     $this->dispatchBrowserEvent('open-scanner-modal');
    // }

    // public function render()
    // {
    //     return view('livewire.create-product');
    // }

}
