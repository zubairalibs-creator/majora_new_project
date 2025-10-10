<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusChanged;

class OrderController extends Controller
{
    // Show all orders
    public function index()
    {
        $orders = Order::with(['customer.detail', 'items.product', 'country', 'state', 'city'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin-panel.orders.index', compact('orders'));
    }

    // Show order details (AJAX)
    public function show($id)
    {
        $order = Order::with(['customer.detail', 'items.product'])->find($id);

        if (!$order) {
            return response()->json(['status' => false, 'message' => 'Order not found']);
        }

        return response()->json(['status' => true, 'order' => $order]);
    }

    // Update order status
    public function status_change(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled,approved',
        ]);

        $order = Order::with('customer')->findOrFail($id);
        $oldStatus = $order->status;
        $order->status = $request->status;
        $order->save();

        // ✅ Safe email send — error handle if Gmail limit exceeded
        try {
            Mail::to($order->customer->email)
                ->queue(new OrderStatusChanged($order, $oldStatus));
        } catch (\Exception $e) {
            \Log::error('Email sending failed for order #' . $order->id . ': ' . $e->getMessage());
            // Optional user feedback (you can show this if you want)
            // return redirect()->back()->with('warning', 'Status updated but email could not be sent.');
        }

        return redirect()->back()->with('success', 'Status updated successfully!');
    }

    // Delete order
    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->back()->with('success', 'Order deleted successfully!');
    }
}
