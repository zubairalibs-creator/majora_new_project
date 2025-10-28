<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SocialLoginController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ProductReviewController;
use Illuminate\Foundation\Auth\EmailVerificationRequest;

// 🌐 Language Switcher
Route::get('/lang/{lang}', function($lang){
    if(!in_array($lang, ['en', 'ar'])) $lang = 'en';
    Session::put('locale', $lang);
    return redirect()->back();
})->name('lang.switch');

// 🏠 Home
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/categories', [HomeController::class, 'categoryPage'])->name('home.categories');
Route::get('/feedback', [HomeController::class, 'feedback'])->name('home.feedback');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');
Route::get('/category/{id?}', [HomeController::class, 'categoryPage'])->name('home.category');
Route::get('/brand/{slug}', [HomeController::class, 'categoryPage'])->name('home.brand');
Route::get('/product/{id}', [HomeController::class, 'showProduct'])->name('home.product');
Route::post('/product/{id}/review', [ProductReviewController::class, 'store'])->name('review.store');
Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place.order');
Route::post('/newsletter', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.store');

// cart page
Route::get('/cart', [CartController::class, 'index'])->name('home.cart');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::put('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');

// Checkout page
Route::get('/checkout', [HomeController::class, 'checkout'])->name('home.checkout');

// 🧑‍💻 Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Unified Dashboard for both Admin & User
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');
});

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
    Route::get('/states/{countryId}', [LocationController::class, 'states'])->name('admin.ajax.states');
    Route::get('/cities/{stateId}', [LocationController::class, 'cities'])->name('admin.ajax.cities');
});

Route::middleware(['role:User'])->prefix('user')->as('user.')->group(function () {
   
});

// Nomod Payment method 
Route::get('/pay', [PaymentController::class, 'showForm'])->name('nomod.form');
Route::post('/nomod/create', [PaymentController::class, 'createPayment'])->name('nomod.create');
Route::get('/nomod/return', [PaymentController::class, 'return'])->name('nomod.return');
Route::post('/nomod/webhook', [PaymentController::class, 'webhook'])->name('nomod.webhook');

Route::get('auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

Route::get('auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);


require __DIR__.'/auth.php';
