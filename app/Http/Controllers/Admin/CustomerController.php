<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index()
    {
        // Fetch users with role 'user' and include phone from user_details
        $customers = User::with(['roles', 'detail:id,user_id,phone'])
            ->whereHas('roles', function ($query) {
                $query->where('name', 'user');
            })
            ->latest()
            ->get();

        // Pass customers to the Blade view
        return view('admin-panel.customers.index', compact('customers'));
    }

    /**
     * Display all orders of a specific customer.
     */
    public function orders(User $customer) // Route model binding
    {
        // Load 'detail' relationship to access phone
        $customer->load('detail');

        // Fetch orders (ensure correct column names)
        $orders = $customer->orders()->latest()->get();

        // Pass customer and orders to the Blade view
        return view('admin-panel.orders.index', compact('customer', 'orders'));
    }
}
