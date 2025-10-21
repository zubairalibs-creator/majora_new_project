<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        $cart = Session::get('cart', []);

        // dd($cart);

        $cart = collect($cart)->map(function ($item) {
            if (isset($item['product_id'])) {
                $product = Product::with('variants')->find($item['product_id']);
                if ($product) {
                    // Match exact variant
                    $variant = $product->variants
                        ->where('color', $item['color'])
                        ->where('size', $item['size'])
                        ->first();

                    // ✅ Ensure image matches category logic
                    if ($variant && $variant->image) {
                        $item['image'] = asset('uploads/products/' . basename($variant->image));
                    } else {
                        $fallbackVariant = $product->variants->first();
                        if ($fallbackVariant && $fallbackVariant->image) {
                            $item['image'] = asset('uploads/products/' . basename($fallbackVariant->image));
                        } elseif ($product->image) {
                            $item['image'] = asset('uploads/products/' . basename($product->image));
                        } else {
                            $item['image'] = asset('uploads/products/no-image.png');
                        }
                    }
                }
            }
            return $item;
        })->toArray();

        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $discount = round($subtotal * 0.2, 2); // 20% discount
        $deliveryFee = 15;
        $total = $subtotal - $discount + $deliveryFee;

        return view('home.cart', compact('cart', 'subtotal', 'discount', 'deliveryFee', 'total'));
    }

    // Add product to cart
    public function add(Request $request, $id)
    {
        $product = Product::with('variants')->findOrFail($id);
        $cart = Session::get('cart', []);

        $quantity = (int) $request->quantity;
        $color = $request->input('color') ?? 'default';
        $size = $request->input('size') ?? 'default';

        $variant = $product->variants
            ->where('color', $color)
            ->where('size', $size)
            ->first();

        $price = $variant->price ?? $product->price;
        $variantImage = optional($product->variants->first())->image;

        if ($variant && $variant->image) {
            $image = asset('uploads/products/' . basename($variant->image));
        } elseif ($variantImage) {
            $image = asset('uploads/products/' . basename($variantImage));
        } elseif ($product->image) {
            $image = asset('uploads/products/' . basename($product->image));
        } else {
            $image = asset('uploads/products/no-image.png');
        }

        $cartKey = $id . '_' . $color . '_' . $size;

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->id,
                'name'       => $product->title,
                'quantity'   => $quantity,
                'price'      => $price,
                'color'      => $color,
                'size'       => $size,
                'image'      => $image,
            ];
        }

        Session::put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // Remove product from cart
    public function remove($key)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    // Update product quantity
    public function update(Request $request, $key)
    {
        $cart = Session::get('cart', []);
        if(isset($cart[$key])){
            $cart[$key]['quantity'] = max(1, (int)$request->quantity);
            Session::put('cart', $cart);
        }
        return redirect()->back();
    }
}
