<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    // Step 1: Show payment form
    public function showForm()
    {
        return view('nomod.form');
    }

    // Step 2: Create payment session via Nomod API
    public function createPayment(Request $request)
    {
        $amount = $request->amount * 100; // Convert AED to fils (Nomod uses smallest currency unit)
        $currency = 'AED'; // or SAR for Saudi clients

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.nomod.api_key'),
                'Accept' => 'application/json',
            ])->post(config('services.nomod.base_url') . '/checkout', [
                'amount' => $amount,
                'currency' => $currency,
                'redirect_url' => route('nomod.return'),
                'metadata' => [
                    'order_id' => uniqid('ORD_'),
                    'customer_email' => $request->email,
                ],
            ]);

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['checkout_url'])) {
                    return redirect()->away($data['checkout_url']);
                }
                return back()->with('error', 'Checkout URL not received from Nomod.');
            }

            return back()->with('error', 'Unable to create payment session.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Step 3: Handle return URL
    public function return(Request $request)
    {
        $paymentId = $request->query('payment_id');
        if (!$paymentId) {
            return redirect()->route('nomod.form')->with('error', 'Payment ID missing.');
        }

        try {
            $verify = Http::withHeaders([
                'Authorization' => 'Bearer ' . config('services.nomod.api_key'),
                'Accept' => 'application/json',
            ])->get(config('services.nomod.base_url') . "/payments/{$paymentId}");

            if ($verify->successful()) {
                $data = $verify->json();
                if (($data['status'] ?? '') === 'paid') {
                    return view('nomod.success', compact('data'));
                } else {
                    return view('nomod.failed', compact('data'));
                }
            }

            return redirect()->route('nomod.form')->with('error', 'Verification failed.');
        } catch (\Exception $e) {
            return redirect()->route('nomod.form')->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Step 4: Webhook (Nomod will POST here after payment)
    public function webhook(Request $request)
    {
        $payload = $request->all();

        if (($payload['event'] ?? '') === 'payment_success') {
            // Mark order as paid in your DB
        }

        return response()->json(['status' => 'ok']);
    }
}
