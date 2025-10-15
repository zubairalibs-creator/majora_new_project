<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\State;
use App\Models\Country;
use App\Models\UserDetail;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // Show profile edit page
    public function edit(Request $request)
    {
        $user = Auth::user();
        $details = $user->details;

        $countries = Country::all();
        $states = State::all();
        $cities = City::all();

        // API request
        if ($request->wantsJson()) {
            return response()->json([
                'user' => $user,
                'details' => $details,
                'countries' => $countries,
                'states' => $states,
                'cities' => $cities
            ]);
        }

        // Web request
        return view('user-panel.profile', compact('user', 'details', 'countries', 'states', 'cities'));
    }

    // Update profile
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate main user fields
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        // Validate user_details fields
        $request->validate([
            'phone' => 'nullable|string|max:20',
            'business_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:500',
            'address2' => 'nullable|string|max:500',
            'zip_code' => 'nullable|string|max:20',
            'dob' => 'nullable|date',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $details = $user->details ?? new UserDetail();
        $details->fill($request->only([
            'phone', 'business_name', 'address', 'address2', 'zip_code', 'dob', 'country_id', 'state_id', 'city_id'
        ]));

        $details->user_id = $user->id;

        // Profile image
        if ($request->hasFile('profile_image')) {
            if (!empty($details->profile_image)) {
                Storage::delete($details->profile_image);
            }
            $details->profile_image = $request->file('profile_image')->store('profile_images');
        }

        $details->save();

        // API response
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully',
                'user' => $user->load('details')
            ]);
        }

        // Web response
        return redirect()->back()->with('success', 'Profile updated successfully');
    }

    // Change Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password changed successfully.');
    }

    // Delete account
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password']
        ]);

        $user = Auth::user();

        // Delete profile image
        if ($user->details && $user->details->profile_image) {
            Storage::delete($user->details->profile_image);
        }

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Account deleted successfully'
            ]);
        }

        return redirect('/')->with('success', 'Account deleted successfully');
    }

    // =========================
    // User Orders (API)
    // =========================

    // GET /api/user/orders
    public function orders(Request $request)
    {
        $orders = Order::with('orderItems.product')
                       ->where('user_id', Auth::id())
                       ->latest()
                       ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    // GET /api/user/orders/{id}
    public function orderDetails($id)
    {
        $order = Order::with('orderItems.product')
                      ->where('user_id', Auth::id())
                      ->findOrFail($id);

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }

    // Web orders page
    public function webOrders()
    {
        $orders = Order::where('user_id', Auth::id())
                    ->latest()
                    ->paginate(10);
        return view('user-panel.order.index', compact('orders'));
    }

    // JSON for single order (for modal)
    public function orderDetailsJson($id)
    {
        $order = Order::with('items.product')
                    ->where('user_id', Auth::id())
                    ->find($id);

        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Order not found']);
        }

        return response()->json([
            'success' => true,
            'order' => [
                'id' => $order->id,
                'order_number' => $order->order_number,
                'status' => $order->status,
                'created_at' => $order->created_at,
                'items' => $order->items->map(function ($item) {
                    return [
                        'product' => [
                            'title' => $item->product->title ?? 'N/A',
                        ],
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                    ];
                }),
            ],
        ]);
    }

    public function orderTracking($id)
    {
        $order = Order::where('user_id', Auth::id())
                    ->select('id', 'order_number', 'status', 'tracking_status', 'updated_at')
                    ->find($id);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ]);
        }

        return response()->json([
            'success' => true,
            'tracking' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'tracking_status' => $order->tracking_status,
                'last_updated' => $order->updated_at->diffForHumans(),
            ],
        ]);
    }
}
