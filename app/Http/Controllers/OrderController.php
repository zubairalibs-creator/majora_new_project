<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Coupon;
use App\Models\ProductVariant; 
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\OrderPlacedMail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        // dd(Session::get('cart'));
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty!');
        }

        // Validate checkout form inputs
        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'phone' => 'required|string|max:20',
            'country_id' => 'required',
            'state_id' => 'required',
            'city_id' => 'required',
            'address' => 'required|string|max:255',
            'postal' => 'required|string|max:20',
        ]);

        // ✅ Ensure user login or auto-register
        if (!Auth::check()) {
            $existingUser = User::where('email', $request->email)->first();

            if ($existingUser) {
                Auth::login($existingUser);
            } else {
                $password = Str::random(10);
                $newUser = User::create([
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'password' => Hash::make($password),
                ]);
                Auth::login($newUser);
                session()->regenerate();
            }
        }

        $user = Auth::user();

        // ✅ Coupon handling
        $coupon = Session::get('coupon');
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $discount = 0;

        if ($coupon) {
            $discount = round($subtotal * ($coupon['discount'] / 100), 2);
        }

        $total = $subtotal - $discount;

        // ✅ Create Order
        $order = new Order();
        $order->user_id = $user->id;
        $order->first_name = $request->first_name;
        $order->last_name = $request->last_name;
        $order->email = $request->email;
        $order->phone = $request->phone;
        $order->country_id = $request->country_id;
        $order->state_id = $request->state_id;
        $order->city_id = $request->city_id;
        $order->address = $request->address;
        $order->postal = $request->postal;
        $order->payment_method = $request->payment_method ?? 'COD';
        $order->status = 'Pending';
        $order->tracking_status = 'Order Placed';
        $order->order_number = 'ORD-' . strtoupper(Str::random(8));
        $order->subtotal = $subtotal;
        $order->discount = $discount;
        $order->total_amount = $total;
        $order->coupon_code = $coupon['code'] ?? null;
        $order->save();

        // ✅ Save order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'color' => $item['color'] ?? null,
                'size' => $item['size'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
        }

        // ✅ Mark coupon as used (if exists)
        if ($coupon) {
            $usedCoupons = Session::get('used_coupons', []);
            $usedCoupons[] = $coupon['code'];
            Session::put('used_coupons', $usedCoupons);
        }

        // ✅ Clear cart and coupon
        Session::forget(['cart', 'coupon']);

        // ✅ Send order confirmation email
        try {
            Mail::to($order->email)->queue(new OrderPlacedMail($order, $cart));
        } catch (\Exception $e) {
            \Log::error('Mail send failed: ' . $e->getMessage());
        }

        // ✅ Redirect based on payment method
        if ($order->payment_method === 'Nomod') {
            // Store order data for payment controller
            session([
                'current_order_id' => $order->id,
                'order_total' => $order->total_amount,
                'order_email' => $order->email,
                'order_number' => $order->order_number,
            ]);

            // Redirect to Nomod payment page
            return redirect()->route('payment.page', [
                'amount' => $order->total_amount,
                'email' => $order->email,
                'order_id' => $order->order_number,
            ]);
        }

        return redirect()->route('order.success');
    }

    public function myOrders()
    {
        $orders = Order::with(['items.product.variants'])
            ->where('user_id', auth()->id())
            ->where('status', '!=', 'Cancelled')  // YE ADD KARO
            ->latest()
            ->get();

        return view('home.MyOrders', compact('orders'));
    }

    public function cancel($id)
    {
        $order = Order::where('user_id', auth()->id())->findOrFail($id);
        $order->status = 'Cancelled';  // YE HAI
        $order->save();

        return back()->with('success', 'Order cancelled successfully.');
    }
}
