<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Mail\OrderStatusChanged;
use App\Mail\OrderTrackingUpdated;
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

        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        if ($request->filled('tracking_status') && $request->tracking_status !== 'All') {
            $query->where('tracking_status', $request->tracking_status);
        }

        if ($request->filled('coupon_code')) {
            $query->where('coupon_code', 'like', "%{$request->coupon_code}%");
        }

        $orders = $query->paginate(10);

        return view('admin-panel.orders.index', compact('orders'));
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
     * Update tracking status + send email
     */
    public function updateTracking(Request $request, $id)
    {
        $order = Order::with('user')->findOrFail($id);
        $order->tracking_status = $request->tracking_status;
        $order->save();

        // Send notification email
        if ($order->user && $order->user->email) {
            Mail::to($order->user->email)->send(new OrderTrackingUpdated($order));
        }

        return response()->json(['success' => true, 'message' => 'Tracking status updated successfully']);
    }

    /**
     * Toggle order status (approved <-> pending)
     */
    public function status_change($id)
    {
        $order = Order::findOrFail($id);

        // Toggle status
        $order->status = ($order->status === 'approved') ? 'pending' : 'approved';
        $order->save();

        // Send email on status change
        if ($order->user && $order->user->email) {
            Mail::to($order->user->email)->send(new OrderStatusChanged($order, $oldStatus));
        }

        return redirect()->route('admin.orders.index')
                         ->with('success', 'Order status updated successfully!');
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
