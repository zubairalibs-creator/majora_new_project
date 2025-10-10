<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run()
    {
        // Get first user
        $user = User::first();

        if (!$user) {
            $this->command->info('No users found! Please create a user first.');
            return;
        }

        // Get some products
        $products = Product::take(3)->get();
        if ($products->isEmpty()) {
            $this->command->info('No products found! Please create products first.');
            return;
        }

        // Create 2 demo orders
        for ($i=1; $i<=2; $i++) {
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                'total_amount' => $products->sum('price'),
                'status' => 'pending',
            ]);

            // Attach products to order
            foreach ($products as $product) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => rand(1,3),
                    'price' => $product->price,
                ]);
            }
        }

        $this->command->info('Demo orders created successfully!');
    }
}
