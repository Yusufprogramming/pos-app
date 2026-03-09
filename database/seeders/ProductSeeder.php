<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            [
                'code' => 'IP15P',
                'name' => 'iPhone 15 Pro Max',
                'quantity' => 50,
                'quantity_alert' => 5,
                'unit' => 'pcs',
                'cost' => 15000000,
                'price' => 17999000,
                'note' => 'iPhone 15 Pro Max 256GB Natural Titanium',
                'category_id' => 1, // Smartphone
                'image' => 'product-images/iphone-15-pro-max.jpg',
            ],
            [
                'code' => 'IP15',
                'name' => 'iPhone 15',
                'quantity' => 75,
                'quantity_alert' => 10,
                'unit' => 'pcs',
                'cost' => 12000000,
                'price' => 14999000,
                'note' => 'iPhone 15 128GB Black',
                'category_id' => 1,
                'image' => 'product-images/iphone-15.jpg',
            ],
            [
                'code' => 'SGZ5F',
                'name' => 'Samsung Galaxy Z Flip 5',
                'quantity' => 35,
                'quantity_alert' => 5,
                'unit' => 'pcs',
                'cost' => 13000000,
                'price' => 15999000,
                'note' => 'Samsung Galaxy Z Flip 5 256GB Cream',
                'category_id' => 1,
                'image' => 'product-images/samsung-flip-5.jpg',
            ],
        ]);
    }
}