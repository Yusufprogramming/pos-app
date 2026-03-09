<?php

namespace App\Livewire;

use App\Models\Sale;
use Livewire\Component;

class NotaModal extends Component
{
    public $open = false;
    public $sale;

    protected $listeners = ['openNotaModal'];

    public function openNotaModal($saleId)
    {
        $this->sale = Sale::with('saleDetails')->find($saleId);
        $this->open = true;
    }

    public function close()
    {
        $this->open = false;
    }

    public function render()
    {
        return view('livewire.nota-modal');
    }
}
