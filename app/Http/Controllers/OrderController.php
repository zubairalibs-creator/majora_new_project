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

        // ✅ Check if user is logged in
        if (!Auth::check()) {
            // Check if user with this email already exists
            $existingUser = User::where('email', $request->email)->first();

            if ($existingUser) {
                // Log that user in
                Auth::login($existingUser);
            } else {
                // Create a new user automatically
                $password = Str::random(10); // random password
                $newUser = User::create([
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email,
                    'password' => Hash::make($password),
                ]);

                Auth::login($newUser);

                session()->regenerate();
            }
        }

        // Now user is guaranteed to be logged in
        $user = Auth::user();

        // Create order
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

        // Clear cart after order
        Session::forget('cart');

        // Send confirmation email
        try {
            Mail::to($order->email)->queue(new OrderPlacedMail($order, $cart));
        } catch (\Exception $e) {
            \Log::error('Mail send failed: ' . $e->getMessage());
        }

        return redirect()->route('home.index')->with('success', '✅ Order placed successfully! Check your email.');
    }

}
