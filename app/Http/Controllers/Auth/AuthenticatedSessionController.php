<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Events\Registered;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Attempt login
        if (! Auth::attempt($request->only('email', 'password'), $request->filled('remember'))) {
            return back()->withErrors([
                'email' => 'Invalid credentials.',
            ]);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        // ✅ Admin login bypass
        if ($user->email === 'admin@gmail.com' || $user->hasRole('Admin')) {
            return redirect()->route('dashboard')->with('success', 'Welcome Admin!');
        }

        // Normal User
        if (! $user->hasVerifiedEmail()) {
            event(new Registered($user)); // Send verification email
            return redirect()->route('verification.notice');
        }

        return redirect()->route('dashboard')->with('success', 'Welcome back!');
    }

    /**
     * Logout
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();
        
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // ✅ Redirect based on user type
        if ($user && $user->email === 'admin@gmail.com') {
            // Admin logout redirect
            return redirect('/admin/login');
        }

        return redirect('/login');
    }
}
