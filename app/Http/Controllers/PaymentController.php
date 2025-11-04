<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * ✅ Step 1: Show the payment form (frontend)
     */
    public function showForm()
    {
        $cart = session('cart', []);
        $subtotal = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        $discount = session('coupon.discount') ?? 0;
        $delivery_fee = 15;
        $total = $subtotal - $discount + $delivery_fee;

        return view('home.payment', compact('cart', 'subtotal', 'discount', 'delivery_fee', 'total'));
    }

    /**
     * ✅ Step 2: Create payment session via Nomod API
     * This will handle Card, Google Pay, and Apple Pay automatically
     */
    public function createPayment(Request $request)
    {
        $amount = $request->amount * 100; // convert AED to fils (Nomod expects in minor units)
        $currency = 'AED'; // adjust if needed (USD, GBP, etc.)

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.nomod.api_key'),
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])->post(config('services.nomod.base_url') . '/checkout', [
                'amount' => $amount,
                'currency' => $currency,
                'redirect_url' => route('payment.return'),
                'metadata' => [
                    'order_id' => uniqid('ORD_'),
                    'customer_email' => $request->email ?? 'guest@example.com',
                ],
                // ✅ Enable Apple Pay, Google Pay, and Cards
                'payment_methods' => ['card', 'google_pay', 'apple_pay'],
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (!empty($data['checkout_url'])) {
                    return redirect()->away($data['checkout_url']);
                }

                return back()->with('error', 'Checkout URL not received from Nomod.');
            }

            Log::error('Nomod API Error', ['response' => $response->body()]);
            return back()->with('error', 'Unable to create payment session.');
        } catch (\Exception $e) {
            Log::error('Nomod Exception: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * ✅ Step 3: Return URL (Nomod redirects here after payment)
     */
    public function return(Request $request)
    {
        $paymentId = $request->query('payment_id');

        if (!$paymentId) {
            return redirect()->route('payment.form')->with('error', 'Payment ID missing.');
        }

        try {
            $verify = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.nomod.api_key'),
                'Accept' => 'application/json',
            ])->get(config('services.nomod.base_url') . "/payments/{$paymentId}");

            if ($verify->successful()) {
                $data = $verify->json();

                if (($data['status'] ?? '') === 'paid') {
                    // ✅ Here you can update your order table: mark order as "Paid"
                    return view('home.payment_success', compact('data'));
                }

                return view('home.payment_failed', compact('data'));
            }

            return redirect()->route('payment.form')->with('error', 'Verification failed.');
        } catch (\Exception $e) {
            return redirect()->route('payment.form')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    /**
     * ✅ Step 4: Webhook (Nomod will POST payment events here)
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();
        Log::info('Nomod Webhook Received', $payload);

        if (($payload['event'] ?? '') === 'payment_success') {
            $orderId = $payload['data']['metadata']['order_id'] ?? null;

            if ($orderId) {
                // ✅ Update order in DB
                // Order::where('order_number', $orderId)->update(['status' => 'Paid']);
            }
        }

        return response()->json(['status' => 'ok']);
    }
}
