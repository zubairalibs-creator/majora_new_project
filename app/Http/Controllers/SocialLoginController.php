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
    /** ---------------- GOOGLE ---------------- */
    public function redirectToGoogle()
    {
        if (Auth::check() && $this->userIsAdmin(Auth::user())) {
            return redirect()->route('dashboard')->with('info', 'Admin cannot use Google login.');
        }
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        if ($this->isAdminEmail($googleUser->getEmail())) {
            return redirect('/login')->with('error', 'Admin cannot login using Google.');
        }

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => Hash::make(Str::random(16)),
                'email_verified_at' => now(),
            ]
        );

        Auth::login($user);

        if (!$user->roles()->exists()) {
            $user->roles()->attach(2); // User role ID
        }

        return $this->redirectAfterLogin($user);
    }

    /** ---------------- FACEBOOK ---------------- */
    public function redirectToFacebook()
    {
        if (Auth::check() && $this->userIsAdmin(Auth::user())) {
            return redirect()->route('dashboard')->with('info', 'Admin cannot use Facebook login.');
        }
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback()
    {
        $facebookUser = Socialite::driver('facebook')->stateless()->user();

        if ($this->isAdminEmail($facebookUser->email)) {
            return redirect('/login')->with('error', 'Admin cannot login using Facebook.');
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
            $user->roles()->attach(2); // User role ID
        }

        return $this->redirectAfterLogin($user);
    }

    /** ---------------- HELPERS ---------------- */
    private function isAdminEmail($email)
    {
        return $email === 'admin@gmail.com';
    }

    private function userIsAdmin($user)
    {
        return $user->roles()->where('name', 'Admin')->exists();
    }

    private function redirectAfterLogin($user)
    {
        if ($this->userIsAdmin($user)) {
            return redirect()->route('dashboard')->with('success', 'Welcome Admin!');
        }

        if (! $user->hasVerifiedEmail()) {
            event(new Registered($user));
            return redirect()->route('verification.notice');
        }

        return redirect()->route('dashboard')->with('success', 'Welcome back!');
    }
}
