<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Coupon;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Mail\OrderStatusChanged;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;

class OrderController extends Controller
{
    /**
     * Display filtered orders
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'user_detail', 'items.product'])->latest();

        // Status filter
        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        // Tracking status filter
        if ($request->filled('tracking_status') && $request->tracking_status !== 'All') {
            $query->where('tracking_status', $request->tracking_status);
        }

        // Coupon code search
        if ($request->filled('coupon_code')) {
            $query->where('coupon_code', 'LIKE', '%' . $request->coupon_code . '%');
        }

        // Category filter (through product -> category pivot)
        if ($request->filled('category') && $request->category !== 'All') {
            $query->whereHas('items.product.categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // Coupon applied / not applied filter
        if ($request->filled('coupon_products') && $request->coupon_products !== 'All') {
            if ($request->coupon_products === 'Yes') {
                $query->whereNotNull('coupon_code');
            } else {
                $query->whereNull('coupon_code');
            }
        }

        $orders = $query->paginate(10);
        $categories = Category::select('id', 'category')->get();

        return view('admin-panel.orders.index', compact('orders', 'categories'));
    }

    /**
     * Show order details via AJAX
     */
    public function show($id)
    {
        $order = Order::with(['user', 'user_detail', 'items.product'])->find($id);

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found'
            ]);
        }

        // Prepare clean JSON for frontend
        $orderData = [
            'id' => $order->id,
            'status' => $order->status,
            'total_amount' => $order->total_amount,
            'user' => [
                'name' => $order->user->name ?? 'N/A',
                'email' => $order->user->email ?? 'N/A',
            ],
            'user_detail' => [
                'phone' => $order->user_detail->phone ?? 'N/A',
                'address' => $order->user_detail->address ?? 'N/A',
                'city' => $order->user_detail->city ?? 'N/A',
                'country' => $order->user_detail->country ?? 'N/A',
            ],
            'items' => $order->items->map(function($item) {
                return [
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'product' => [
                        'title' => $item->product->title ?? $item->product->name ?? 'N/A'
                    ]
                ];
            }),
        ];

        return response()->json([
            'status' => true,
            'order' => $orderData
        ]);
    }

    /**
     * Order status change + Mail send 
     */
    public function status_change(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if($request->has('status')) {
            $order->status = $request->status;
        }

        if($request->has('tracking_status')) {
            $order->tracking_status = $request->tracking_status;
        }

        $order->save();

        return response()->json([
            'success' => true,
            'message' => '✅ Order updated successfully!'
        ]);
    }

    public function sendOrderEmail($id)
    {
        $order = Order::with('user')->findOrFail($id);

        try {
            if ($order->user && $order->user->email) {
                \Log::info('📧 Trying to send email to: ' . $order->user->email);
                \Mail::to($order->user->email)->send(new \App\Mail\OrderStatusChanged($order, $order->status));
                \Log::info('✅ Email sent successfully to: ' . $order->user->email);
            } else {
                \Log::warning('⚠️ No email address found for order ID: ' . $order->id);
            }

            return response()->json([
                'success' => true,
                'message' => '📧 Email sent successfully!'
            ]);

        } catch (\Exception $e) {
            \Log::error('❌ Email send failed for order ID ' . $order->id . ': ' . $e->getMessage());
            \Log::error($e->getTraceAsString()); // 👈 this line will log full error details

            return response()->json([
                'success' => false,
                'message' => '⚠️ Email send failed. Check laravel.log for details.'
            ]);
        }
    }

    /**
     * Delete an order
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->back()->with('success', '🗑️ Order deleted successfully!');
    }
}
