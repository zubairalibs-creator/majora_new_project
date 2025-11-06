<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('Admin')) {
            $totalOrders = Order::count();
            $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
            $todayRevenue = Order::whereDate('created_at', now())->where('status', 'completed')->sum('total_amount');

            $yesterdayRevenue = Order::whereDate('created_at', now()->subDay())->where('status', 'completed')->sum('total_amount');
            $weekRevenue = Order::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->where('status', 'completed')->sum('total_amount');
            $lastWeekRevenue = Order::whereBetween('created_at', [now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek()])
                ->where('status', 'completed')->sum('total_amount');

            $dailyGrowth = $yesterdayRevenue > 0 ? (($todayRevenue - $yesterdayRevenue) / $yesterdayRevenue) * 100 : 0;
            $weeklyGrowth = $lastWeekRevenue > 0 ? (($weekRevenue - $lastWeekRevenue) / $lastWeekRevenue) * 100 : 0;

            $monthlyRevenue = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as revenue')
                ->whereYear('created_at', now()->year)
                ->where('status', 'completed')
                ->groupBy('month')
                ->pluck('revenue', 'month')
                ->toArray();

            $months = collect(range(1, 12))->map(fn($m) => [
                'month' => Carbon::create()->month($m)->format('M'),
                'revenue' => $monthlyRevenue[$m] ?? 0
            ]);

            $topCustomers = User::whereHas('roles', fn($q) => $q->where('name', 'user'))
                ->with('orders')
                ->get()
                ->map(function ($user) {
                    $user->total_spent = $user->orders->sum('total_amount');
                    $user->total_orders = $user->orders->count();
                    return $user;
                })
                ->sortByDesc('total_spent')
                ->take(5);

            return view('dashboard', compact(
                'user',
                'totalOrders',
                'totalRevenue',
                'todayRevenue',
                'dailyGrowth',
                'weeklyGrowth',
                'months',
                'topCustomers'
            ));
        }

        // USER DASHBOARD — بالکل صحیح طریقے سے
        $userOrders = Order::where('user_id', $user->id)
            ->orWhere('email', $user->email)           // ای میل سے بھی ڈھونڈو
            ->orWhere('phone', $user->phone)           // فون سے بھی
            ->orWhereNull('user_id')                   // guest آرڈرز
            ->latest()
            ->take(10)
            ->get();

        // اگر اب بھی خالی ہے تو order_number میں ID یا ای میل ڈھونڈو
        if ($userOrders->isEmpty()) {
            $userOrders = Order::where('order_number', 'like', "%{$user->id}%")
                ->orWhere('order_number', 'like', "%{$user->email}%")
                ->latest()
                ->take(10)
                ->get();
        }

        // اب یہاں سب کچھ صحیح سیٹ کرو
        $totalOrders = $userOrders->count();
        $pendingOrders = $userOrders->where('status', 'pending')->count();
        $completedOrders = $userOrders->where('status', 'completed')->count();
        $totalSpent = $userOrders->where('status', 'completed')->sum('total_amount');

        return view('dashboard', compact(
            'user',
            'userOrders',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'totalSpent'
        ));
    }

    // 🆕 Sales Analytics
    public function salesAnalytics(Request $request)
    {
        $query = Order::query();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->with('user')->latest()->get();

        $totalOrders = $orders->count();
        $completedOrders = $orders->where('status', 'completed')->count();
        $totalRevenue = $orders->where('status', 'completed')->sum('total_amount');
        $averageOrderValue = $completedOrders > 0 ? $totalRevenue / $completedOrders : 0;

        $salesData = $orders
            ->groupBy(fn($order) => $order->created_at->format('d M'))
            ->map(fn($dayOrders) => $dayOrders->where('status', 'completed')->sum('total_amount'))
            ->toArray();

        return view('admin-panel.reports.sales', compact(
            'orders',
            'totalOrders',
            'completedOrders',
            'totalRevenue',
            'averageOrderValue',
            'salesData'
        ));
    }
}
