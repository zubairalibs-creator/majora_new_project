<?php

namespace App\Http\Controllers;

use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SocialLoginController extends Controller
{
    public function redirectToGoogle() {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback() {
        $googleUser = Socialite::driver('google')->stateless()->user( );

        $user = User::updateOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt(Str::random(16)),
            ]
        );

        Auth::login($user);

        // ✅ Role assign karna agar pehle assign nahi hua
        if (!$user->roles()->exists()) {
            $defaultRoleId = 2; // Example: 2 = "User" role id
            $user->roles()->attach($defaultRoleId);
        }

        return redirect('/dashboard');
    }

    public function redirectToFacebook() {
        return Socialite::driver('facebook')->redirect();
    }

    public function handleFacebookCallback() {
        $facebookUser = Socialite::driver('facebook')->stateless()->user();

        $user = User::updateOrCreate(
            ['email' => $facebookUser->getEmail()],
            [
                'name' => $facebookUser->getName(),
                'password' => bcrypt(Str::random(16)),
            ]
        );

        Auth::login($user);

        // ✅ Role assign
        if (!$user->roles()->exists()) {
            $defaultRoleId = 2; // Example: 2 = "User" role id
            $user->roles()->attach($defaultRoleId);
        }

        return redirect('/dashboard');
    }
}
