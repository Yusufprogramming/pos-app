<?php

namespace App\Observers;

use App\Models\Sale;
use App\Models\Product;

class SaleObserver
{
    // Event saat penjualan dibuat
    public function created(Sale $sale)
    {
        // Pastikan saleDetails dimuat
        $sale->loadMissing('saleDetails');
        
        foreach ($sale->saleDetails as $detail) {
            $product = Product::find($detail->product_id);
            if ($product) {
                $product->decrement('quantity', $detail->quantity);
            }
        }
    }

    // Event saat penjualan dihapus
    // public function deleted(Sale $sale)
    // {
    //     // Cek apakah relasi bisa dipanggil
    //     $sale->loadMissing('saleDetails');
    
    //     foreach ($sale->saleDetails as $detail) {
    //         $product = Product::find($detail->product_id);
    //         if ($product) {
    //             $product->increment('quantity', $detail->quantity);
    //         }
    //     }
    // }
    
}
