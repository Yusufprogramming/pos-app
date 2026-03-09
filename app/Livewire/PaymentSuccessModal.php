<?php

namespace App\Livewire;

use Livewire\Component;

class PaymentSuccessModal extends Component
{
    public $show = false;
    public $sale = [];
    public $products = [];
    public $change = 0;
    public $company = null;

    protected $listeners = [
        'showPaymentSuccess' => 'handlePaymentSuccess'
    ];

    public function handlePaymentSuccess(array $data)
    {
        $this->sale = $data['sale']->toArray(); // Convert to array if Eloquent model
        $this->products = $data['products'];
        $this->change = $data['change'];
        $this->company = $data['company']->toArray();
        $this->show = true;
    }

    public function render()
    {
        return view('livewire.payment-success-modal');
    }
}