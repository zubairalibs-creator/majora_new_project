<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Auth\Events\Registered;

class SocialLoginController extends Controller
{
    /** ---------------- GOOGLE LOGIN ---------------- **/
    public function redirectToGoogle()
    {
        // 🚫 Agar admin already logged in hai, block
        if (Auth::check() && $this->userIsAdmin(Auth::user())) {
            return redirect()->route('admin.dashboard')
                ->with('info', 'Admin cannot use Google login.');
        }

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // 🚫 Prevent admin Gmail from using Google login
        if ($this->isAdminEmail($googleUser->getEmail())) {
            return redirect('/login')->with('error', 'Admin accounts cannot log in using Google.');
        }

        // ✅ Create or update user
        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => Hash::make(Str::random(16)),
                'email_verified_at' => now(),
            ]
        );

        Auth::login($user);

        // ✅ Assign default role if not assigned
        if (!$user->roles()->exists()) {
            $user->roles()->attach(2); // Role ID 2 = "User"
        }

        return $this->redirectAfterLogin($user);
    }

    /** ---------------- FACEBOOK LOGIN ---------------- **/
    public function redirectToFacebook()
    {
        if (Auth::check() && $this->userIsAdmin(Auth::user())) {
            return redirect()->route('admin.dashboard')
                ->with('info', 'Admin cannot use Facebook login.');
        }

        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        $facebookUser = Socialite::driver('facebook')->stateless()->user();

        if ($this->isAdminEmail($facebookUser->email)) {
            return redirect('/login')->with('error', 'Admin accounts cannot log in using Facebook.');
        }

        $user = User::updateOrCreate(
            ['email' => $facebookUser->email],
            [
                'name' => $facebookUser->name,
                'password' => Hash::make(Str::random(16)),
                'email_verified_at' => now(),
            ]
        );

        Auth::login($user);

        if (!$user->roles()->exists()) {
            $user->roles()->attach(2); // Role ID 2 = "User"
        }

        return $this->redirectAfterLogin($user);
    }

    /** ---------------- HELPER METHODS ---------------- **/

    // Check if email belongs to admin
    private function isAdminEmail($email)
    {
        // ✅ Change this to match your admin email(s)
        return $email === 'admin@gmail.com';
    }

    // Check if logged-in user has admin role
    private function userIsAdmin($user)
    {
        return $user->roles()->where('name', 'Admin')->exists();
    }

    // Decide redirect path after login
    private function redirectAfterLogin($user)
    {
        if ($this->userIsAdmin($user)) {
            return redirect()->route('admin.dashboard');
        }

        if (!$user->hasVerifiedEmail()) {
            event(new Registered($user)); // Trigger verification email
            return redirect()->route('verification.notice');
        }

        return redirect()->route('user.dashboard');
    }
}
