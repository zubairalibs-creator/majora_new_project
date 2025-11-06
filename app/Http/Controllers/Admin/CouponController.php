<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;

class CouponController extends Controller
{
    // List all coupons
    public function index()
    {
        $coupons = Coupon::paginate(10);

        // Translate promo_code for current locale
        $coupons->transform(function ($coupon) {
            $coupon->promo_code = $this->translatePromoCode($coupon->promo_code);
            return $coupon;
        });

        return view('admin-panel.coupons-manage.index', compact('coupons'));
    }

    // Show create form
    public function create()
    {
        return view('admin-panel.coupons-manage.create');
    }

    // Store new coupon
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|unique:coupons,promo_code',
            'discount' => 'required|integer|min:0|max:100',
        ]);

        Coupon::create([
            'promo_code' => TranslationHelper::translatePromoCode($request->promo_code),
            'discount' => $request->discount,
            'status' => 0,
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon created successfully.');
    }

    // Show edit form
    public function edit(Coupon $coupon)
    {
        // Ensure the promo_code is shown as string for form
        $coupon->promo_code = $this->translatePromoCode($coupon->promo_code);
        return view('admin-panel.coupons-manage.edit', compact('coupon'));
    }

    // Update coupon
    public function update(Request $request, Coupon $coupon)
    {
        $request->validate([
            'promo_code' => 'required|unique:coupons,promo_code,' . $coupon->id,
            'discount' => 'required|integer|min:0|max:100',
        ]);

        $coupon->update([
            'promo_code' => TranslationHelper::translatePromoCode($request->promo_code),
            'discount' => $request->discount,
        ]);

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon updated successfully.');
    }

    // Delete coupon
    public function destroy(Coupon $coupon)
    {
        $coupon->delete();
        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon deleted successfully.');
    }

    // Toggle status
    public function status_change($id)
    {
        $coupon = Coupon::findOrFail($id);

        // Toggle status between Active (1) and Deactivated (2)
        if ($coupon->status == 0 || $coupon->status == 2) {
            $coupon->status = 1; // Activate
        } elseif ($coupon->status == 1) {
            $coupon->status = 2; // Deactivate
        }

        $coupon->save();

        return redirect()->route('admin.coupons.index')
            ->with('success', 'Coupon status updated successfully!');
    }

    // Helper: get promo_code based on current locale
    private function translatePromoCode($promo_code)
    {
        if (is_array($promo_code)) {
            $locale = App::getLocale();
            return $promo_code[$locale] ?? $promo_code['en'] ?? null;
        }
        return $promo_code;
    }
}
