<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    // Show cart page
    public function index()
    {
        $cart = Session::get('cart', []);
        $coupon = Session::get('coupon');

        // If cart is empty, clear coupon
        if (empty($cart)) {
            Session::forget('coupon');
            $coupon = null;
        }

        // Load product + variant images only if missing
        $cart = collect($cart)->map(function ($item) {
            // Keep existing image if already set
            if (!empty($item['image'])) {
                return $item;
            }

            if (isset($item['product_id'])) {
                $product = Product::with('variants')->find($item['product_id']);
                if ($product) {
                    $variant = $product->variants
                        ->where('color', $item['color'])
                        ->where('size', $item['size'])
                        ->first();

                    if ($variant && $variant->image) {
                        $item['image'] = asset('uploads/products/' . basename($variant->image));
                    } elseif ($product->image) {
                        $item['image'] = asset('uploads/products/' . basename($product->image));
                    } else {
                        $item['image'] = asset('uploads/products/no-image.png');
                    }
                }
            }
            return $item;
        })->toArray();

        // Cart summary
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $discountPercent = $coupon['discount'] ?? 0;
        $discount = round($subtotal * ($discountPercent / 100), 2);
        $deliveryFee = 15;
        $total = $subtotal - $discount + $deliveryFee;

        return view('home.cart', compact('cart', 'subtotal', 'discount', 'deliveryFee', 'total'));
    }

    // Apply Coupon Code
    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);

        $code = trim($request->coupon_code);

        // Find active coupon
        $coupon = Coupon::where('promo_code', $code)
                        ->where('status', 1)
                        ->first();

        if (!$coupon) {
            Session::forget('coupon');
            return redirect()->back()->with('error', 'Invalid or inactive coupon code.');
        }

        // Check if coupon was already used by this user/session
        if (Session::has('used_coupons') && in_array($code, Session::get('used_coupons'))) {
            return redirect()->back()->with('error', 'You have already used this coupon.');
        }

        // Save coupon in session for discount
        Session::put('coupon', [
            'code' => $coupon->promo_code,
            'discount' => $coupon->discount,
        ]);

        // Mark coupon as used (session-based)
        $usedCoupons = Session::get('used_coupons', []);
        $usedCoupons[] = $code;
        Session::put('used_coupons', $usedCoupons);

        return redirect()->back()->with('success', 'Coupon applied successfully!');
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

        // If cart is empty, clear coupon
        if (empty($cart)) {
            Session::forget('coupon');
        }

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    // Update product quantity
    public function update(Request $request, $key)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = max(1, (int) $request->quantity);
            Session::put('cart', $cart);
        }
        return redirect()->back();
    }
}
