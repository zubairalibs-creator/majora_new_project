<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers with total spend and orders count.
     */
    public function index()
    {
        $customers = User::with(['roles', 'detail:id,user_id,phone'])
            ->whereHas('roles', fn($q) => $q->where('name', 'user'))
            ->withCount('orders')
            ->get()
            ->map(function ($customer) {
                $customer->total_spent = $customer->orders->sum('total') ?? 0;
                return $customer;
            });

        return view('admin-panel.customers.index', compact('customers'));
    }

    /**
     * Display all orders for a specific customer.
     */
    public function orders(User $customer)
    {
        $customer->load('detail');
        $orders = $customer->orders()->latest()->get();

        $total_spent = $orders->sum('total');
        $total_orders = $orders->count();

        return view('admin-panel.customers.orders', compact('customer', 'orders', 'total_spent', 'total_orders'));
    }

    /**
     * Show top customers by spending (for dashboard or reports).
     */
    public function topCustomers()
    {
        $topCustomers = User::whereHas('roles', fn($q) => $q->where('name', 'user'))
            ->with(['orders'])
            ->get()
            ->map(function ($user) {
                $user->total_spent = $user->orders->sum('total');
                $user->total_orders = $user->orders->count();
                return $user;
            })
            ->sortByDesc('total_spent')
            ->take(10);

        return view('admin-panel.reports.top-customers', compact('topCustomers'));
    }
}
