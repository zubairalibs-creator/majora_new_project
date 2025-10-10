<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::create([
            'title' => 'Demo Product 1',
            'price' => 1000,
            'description' => 'This is a demo product.',
        ]);

        Product::create([
            'title' => 'Demo Product 2',
            'price' => 1500,
            'description' => 'Another demo product.',
        ]);
    }
}
