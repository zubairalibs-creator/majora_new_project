<?php

namespace App\Http\Controllers\Admin;

use App\Models\Country;
use Illuminate\Http\Request;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\App;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SettingController extends Controller
{
    /**
     * Show profile settings page
     */
    public function index()
    {
        $user = Auth::user();
        $user->load('detail');
        $countries = Country::all();
        return view('admin-panel.profile', compact('user', 'countries'));
    }

    /**
     * Update basic profile info (name, phone, image)
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'dob' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $user = Auth::user();
        $user->name = TranslationHelper::translateToArabic($request->name);
        $user->save();

        // Update user_details for phone and profile image
        $userDetail = $user->detail ?? $user->detail()->create([]);

        // Upload profile image
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profile'), $filename);
            $userDetail->profile_image = $filename;
        }

        $userDetail->phone = $request->phone;
        $userDetail->dob = $request->dob;
        $userDetail->save();

        return back()->with('success', 'Profile updated successfully!');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password updated successfully!');
    }

    /**
     * Update business information
     */
    public function updateBusinessInfo(Request $request)
    {
        $request->validate([
            'business_name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'address2' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:50',
            'country_id' => 'nullable|exists:countries,id',
            'state_id' => 'nullable|exists:states,id',
            'city_id' => 'nullable|exists:cities,id',
        ]);

        $user = Auth::user();
        $userDetail = $user->detail ?? $user->detail()->create([]);

        $userDetail->business_name = TranslationHelper::translateToArabic($request->business_name);
        $userDetail->address = TranslationHelper::translateToArabic($request->address);
        $userDetail->address2 = TranslationHelper::translateToArabic($request->address2);
        $userDetail->phone = $request->phone;
        $userDetail->country_id = $request->country_id;
        $userDetail->state_id = $request->state_id;
        $userDetail->city_id = $request->city_id;

        $userDetail->save();

        return back()->with('success', 'Business information updated successfully!');
    }
}
