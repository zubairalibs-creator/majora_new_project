<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusChanged;

class OrderController extends Controller
{
    /**
     * Display filtered orders list
     */
    public function index(Request $request)
    {
        $query = Order::with(['user', 'user_detail', 'items.product'])->latest();

        // Filter by Status
        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        // Filter by Tracking Status
        if ($request->filled('tracking_status') && $request->tracking_status !== 'All') {
            $query->where('tracking_status', $request->tracking_status);
        }

        // Filter by Coupon Code
        if ($request->filled('coupon_code')) {
            $query->where('coupon_code', 'LIKE', '%' . $request->coupon_code . '%');
        }

        // Filter by Category (through product relation)
        if ($request->filled('category') && $request->category !== 'All') {
            $query->whereHas('items.product.categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // Filter by Coupon Applied or Not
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
     * Show order details (AJAX)
     */
    public function show($id)
    {
        $order = Order::with(['user', 'user_detail', 'items.product'])->find($id);

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => '❌ Order not found.'
            ]);
        }

        // Prepare order data cleanly
        $orderData = [
            'id' => $order->id,
            'order_number' => $order->order_number,
            'status' => $order->status,
            'tracking_status' => $order->tracking_status,
            'total_amount' => $order->total_amount,
            'coupon_code' => $order->coupon_code ?? 'N/A',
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
            'items' => $order->items->map(function ($item) {
                return [
                    'product' => [
                        'title' => $item->product->title ?? $item->product->name ?? 'N/A',
                    ],
                    'quantity' => $item->quantity,
                    'price' => number_format($item->price, 2), // ✅ proper format
                    'subtotal' => number_format($item->quantity * $item->price, 2), // ✅ subtotal added
                ];
            }),
        ];

        return response()->json([
            'status' => true,
            'order' => $orderData
        ]);
    }

    /**
     * Change Order or Tracking Status
     */
    public function status_change(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($request->has('status')) {
            $order->status = $request->status;
        }

        if ($request->has('tracking_status')) {
            $order->tracking_status = $request->tracking_status;
        }

        $order->save();

        return response()->json([
            'success' => true,
            'message' => '✅ Order updated successfully!'
        ]);
    }

    /**
     * Send Order Status Email
     */
    public function sendOrderEmail($id)
    {
        try {
            $order = Order::with(['user', 'items.product'])->findOrFail($id);

            if (!$order->user || !$order->user->email) {
                return response()->json([
                    'success' => false,
                    'message' => 'No customer email found.'
                ], 404);
            }

            // 📩 Send Email using Mailable
            $oldStatus = $order->getOriginal('status') ?? 'Pending';
            Mail::to($order->user->email)->send(new OrderStatusChanged($order, $oldStatus));

            return response()->json([
                'success' => true,
                'message' => '📧 Email sent successfully to customer!'
            ]);

        } catch (\Exception $e) {
            \Log::error('API Email Send Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Email sending failed. ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete an Order
     */
    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->back()->with('success', '🗑️ Order deleted successfully!');
    }
}
