<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Mail\OrderPlacedMail;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class OrderController extends Controller
{
    public function placeOrder(Request $request)
    {
        // ✅ Ensure user is logged in
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'You must be logged in to place an order.');
        }

        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty!');
        }

        $user = Auth::user(); // Logged-in user

        $order = new Order();
        $order->user_id = $user->id;
        $order->first_name = $request->first_name;
        $order->last_name = $request->last_name;
        $order->email = $user->email; // User email from auth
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
        $order->total_amount = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $order->save();

        // Save order items
        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'color' => $item['color'] ?? null,
                'size' => $item['size'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'variant_image' => $item['variant_image'] ?? null,
            ]);
        }

        // Clear cart
        Session::forget('cart');

        // Send email
        Mail::to($order->email)->send(new OrderPlacedMail($order, $cart));

        return redirect()->route('home.index')->with('success', '✅ Order placed successfully! Check your email.');
    }

}
