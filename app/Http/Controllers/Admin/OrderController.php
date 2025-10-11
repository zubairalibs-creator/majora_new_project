<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /**
     * Display all orders
     */
    public function index()
    {
        // Eager load user (name & email), user_detail (phone, address, city, country), and items with product
        $orders = Order::with(['user', 'user_detail', 'items.product'])
                       ->orderBy('created_at', 'desc')
                       ->get();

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
     * Toggle order status (approved <-> pending)
     */
    public function status_change($id)
    {
        $order = Order::findOrFail($id);

        // Toggle status
        $order->status = ($order->status === 'approved') ? 'pending' : 'approved';
        $order->save();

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
