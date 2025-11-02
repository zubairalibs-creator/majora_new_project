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

        $coupon = Coupon::where('promo_code', $code)
                        ->where('status', 1)
                        ->first();

        // ❌ Invalid coupon
        if (!$coupon) {
            Session::forget('coupon');
            if ($request->ajax()) {
                return response()->json(['error' => 'Invalid or inactive coupon code'], 400);
            }
            return redirect()->back()->with('error', 'Invalid or inactive coupon code.');
        }

        // ⚠️ Already applied
        if (Session::has('coupon') && Session::get('coupon.code') === $code) {
            if ($request->ajax()) {
                return response()->json(['error' => 'This coupon is already applied!'], 400);
            }
            return redirect()->back()->with('error', 'This coupon is already applied!');
        }

        // ⚠️ Coupon used before
        if (Session::has('used_coupons') && in_array($code, Session::get('used_coupons'))) {
            if ($request->ajax()) {
                return response()->json(['error' => 'You have already used this coupon before.'], 400);
            }
            return redirect()->back()->with('error', 'You have already used this coupon before.');
        }

        // ✅ Apply coupon
        Session::put('coupon', [
            'code' => $coupon->promo_code,
            'discount' => $coupon->discount,
        ]);

        // Track used coupons
        $usedCoupons = Session::get('used_coupons', []);
        $usedCoupons[] = $code;
        Session::put('used_coupons', $usedCoupons);

        if ($request->ajax()) {
            return response()->json($this->getCartData());
        }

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
    public function remove(Request $request, $key)
    {
        $cart = Session::get('cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put('cart', $cart);
        }

        if (empty($cart)) {
            Session::forget('coupon');
        }

        if ($request->ajax()) {
            return response()->json($this->getCartData());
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

        if ($request->ajax()) {
            return response()->json($this->getCartData());
        }

        return redirect()->back();
    }

    private function getCartData()
    {
        $cart = Session::get('cart', []);
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $coupon = Session::get('coupon');
        $discountPercent = $coupon['discount'] ?? 0;
        $discount = round($subtotal * ($discountPercent / 100), 2);
        $deliveryFee = 15;
        $total = $subtotal - $discount + $deliveryFee;

        // Build cart HTML
        $cartHtml = '';
        if(count($cart) > 0){
            foreach($cart as $key => $item){
                $cartHtml .= '
                <div class="cart-item d-flex p-3 mb-0 position-relative">
                    <img src="'.$item['image'].'" alt="'.$item['name'].'" width="100" height="100" style="border-radius: 10px; object-fit: cover;">
                    <div class="ms-3 flex-grow-1 d-flex flex-column justify-content-center">
                        <h6 class="mb-2">'.$item['name'].'</h6>
                        <small><b>Size:</b> '.$item['size'].'</small>
                        <small><b>Color:</b> '.$item['color'].'</small>
                        <small><b>Quantity:</b> '.$item['quantity'].'</small>
                        <p class="mb-0 mt-3"><b>$'.number_format($item['price'],2).'</b></p>
                    </div>
                    <div class="d-flex flex-column justify-content-between align-items-end">
                        <button class="btn btn-sm btn-danger remove-item" data-key="'.$key.'"><i class="bi bi-trash"></i></button>
                        <div class="d-flex align-items-center bg-light border rounded-pill">
                            <button class="btn btn-sm update-qty" data-key="'.$key.'" data-qty="'.max($item['quantity']-1,1).'">-</button>
                            <span class="mx-2">'.$item['quantity'].'</span>
                            <button class="btn btn-sm update-qty" data-key="'.$key.'" data-qty="'.($item['quantity']+1).'">+</button>
                        </div>
                    </div>
                </div>
                <div class="my-2" style="height:1px;background:#000;"></div>';
            }
        } else {
            $cartHtml = '<p class="text-center">Your cart is empty.</p>';
        }

        // Build summary HTML
        $summaryHtml = '
            <h4 class="fount mb-4">Order Summary</h4>
            <div class="d-flex justify-content-between mb-2"><span>Subtotal</span><span>$'.$subtotal.'</span></div>
            <div class="d-flex justify-content-between mb-2"><span>Discount</span><span class="text-danger">-$'.$discount.'</span></div>
            <div class="d-flex justify-content-between mb-2"><span>Delivery Fee</span><span>$'.$deliveryFee.'</span></div>
            <hr>
            <div class="d-flex justify-content-between mb-3 fs-5"><span>Total</span><span>$'.$total.'</span></div>
            <hr>
            <form id="coupon-form" action="'.url('cart/apply-coupon').'" method="POST" class="d-flex align-items-center mb-3">
                <input type="hidden" name="_token" value="'.csrf_token().'">
                <div class="position-relative flex-grow-1 me-2">
                    <input type="text" name="coupon_code"
                            class="form-control bg-light rounded-pill ps-5 py-2"
                            placeholder="Add promo code"
                            style="width:100%; height:45px;">
                    <i class="bi bi-tag-fill position-absolute" style="left:16px;top:50%;transform:translateY(-50%);color:#6c757d;"></i>
                </div>
                <button type="submit" class="apply-btn btn btn-dark rounded-pill px-4 py-2"
                        style="width:20%; height:45px; white-space:nowrap;">
                    Apply
                </button>
            </form>';

        if($coupon){
            $summaryHtml .= '<p class="text-success mb-2">
                Coupon Applied: <b>'.$coupon['code'].'</b> ('.$coupon['discount'].'% OFF)
            </p>';
        }

        $summaryHtml .= '<a href="'.route('home.checkout').'" class="btn btn-dark w-100 rounded-pill py-2">Go to Checkout →</a>';

        return ['cartHtml' => $cartHtml, 'summaryHtml' => $summaryHtml];
    }

    public function getCount()
    {
        $cart = Session::get('cart', []);
        return response()->json(['count' => count($cart)]);
    }

}
