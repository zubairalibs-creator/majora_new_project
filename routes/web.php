<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\SocialLoginController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// 🌐 Language Switcher
Route::get('/lang/{lang}', function($lang){
    if(!in_array($lang, ['en', 'ar'])) $lang = 'en';
    Session::put('locale', $lang);
    return redirect()->back();
})->name('lang.switch');

// 🏠 Home
Route::get('/', function () {
    return view('welcome');
});

// 🧑‍💻 Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Email Verification Routes
Route::get('/email/verify', function () {
    return view('auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect('/dashboard')->with('success', 'Email verified successfully!');
})->middleware(['auth', 'signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Verification link has been resent to your email.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');



// 🧭 Admin Routes
Route::middleware(['role:Admin'])->prefix('admin')->as('admin.')->group(function () {

});

Route::middleware(['role:User'])->prefix('user')->as('user.')->group(function () {
   
});

Route::get('auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

Route::get('auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);


require __DIR__.'/auth.php';
