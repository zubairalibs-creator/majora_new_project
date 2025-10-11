<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure at least one user exists
        $user = User::first();
        if (!$user) {
            $this->command->warn('⚠️ No users found! Please create a user first.');
            return;
        }

        // Ensure at least one product exists
        $products = Product::all();
        if ($products->isEmpty()) {
            $this->command->warn('⚠️ No products found! Please seed products first.');
            return;
        }

        // Create 2 demo orders
        for ($i = 1; $i <= 2; $i++) {
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(Str::random(6)),
                'total_amount' => 0,
                'status' => 'pending',
            ]);

            // 🧩 FIX: if less than 2 products, don't use random() with larger number
            $productCount = $products->count();
            $selectCount = min($productCount, rand(1, 3)); // never ask for more than available
            $selectedProducts = $products->random($selectCount);

            $total = 0;

            foreach ($selectedProducts as $product) {
                $available = $product->inventory ?? 10; // assume 10 if null
                $quantity  = rand(1, 3);
                if ($quantity > $available) {
                    $quantity = $available;
                }

                $price = $product->price;
                $total += $price * $quantity;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);
            }

            $order->update(['total_amount' => $total]);
        }

        $this->command->info('✅ Orders and items seeded successfully!');
    }
}
