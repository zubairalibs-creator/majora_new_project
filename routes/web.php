<?php

use Illuminate\Http\Request;
use App\Models\ProductReview;
use App\Helpers\TranslationHelper;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SocialLoginController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\Auth\AdminLoginController;

// 🌐 Language Switcher
Route::get('/lang/{lang}', function($lang){
    if(!in_array($lang, ['en', 'ar'])) $lang = 'en';
    Session::put('locale', $lang);
    return redirect()->back();
})->name('lang.switch');
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// 🏠 Home
Route::get('/', [HomeController::class, 'index'])->name('home.index');
Route::get('/categories', [HomeController::class, 'categoryPage'])->name('home.categories');
Route::get('/feedback', [FeedbackController::class, 'index'])->name('feedback.index');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/about', [HomeController::class, 'about'])->name('home.about');
Route::get('/contact', [HomeController::class, 'contact'])->name('home.contact');
Route::post('/contact/send', [ContactController::class, 'send'])->name('home.contact.store');
Route::get('/category/{id?}', [HomeController::class, 'categoryPage'])->name('home.category');
Route::get('/brand/{slug}', [HomeController::class, 'categoryPage'])->name('home.brand');
Route::get('/product/{id}', [HomeController::class, 'showProduct'])->name('home.product');
Route::post('/product/{id}/review', [ProductReviewController::class, 'store'])->name('review.store');
Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place.order');
Route::post('/newsletter', [HomeController::class, 'subscribeNewsletter'])->name('newsletter.store');
Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('home.myOrders');
Route::post('/cancel-order/{id}', [OrderController::class, 'cancel'])->name('home.order.cancel');
Route::get('/search', [HomeController::class, 'search'])->name('search.products');
// cart page
Route::get('/cart', [CartController::class, 'index'])->name('home.cart');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{key}', [CartController::class, 'remove'])->name('cart.remove');
Route::put('/cart/update/{key}', [CartController::class, 'update'])->name('cart.update');
Route::post('/cart/apply-coupon', [CartController::class, 'applyCoupon'])->name('cart.applyCoupon');
Route::get('/cart/count', function () {
    $cart = session('cart', []);
    return response()->json(['count' => count($cart)]);
})->name('cart.count');
// Checkout page
Route::get('/checkout', [HomeController::class, 'checkout'])->name('home.checkout');
Route::get('/order-success', function () {
    return view('home.OrderCompletePage');
})->name('order.success');
Route::get('/payment-page', function () {
    return view('home.payment');
})->name('payment-page');
Route::post('/order/cancel/{id}', [OrderController::class, 'cancel'])->name('order.cancel');
// 🧑‍💻 Dashboard
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        $user = Auth::user();

        // 🧠 Admin login — no verification required
        if ($user->roles()->where('name', 'Admin')->exists()) {
            return redirect()->route('admin.dashboard');
        }

        // 🧍 Normal User — must verify email
        if (!$user->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return view('dashboard');
    })->name('dashboard');
});


// Admin Routes
Route::middleware(['role:Admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [ReportController::class, 'index'])->name('dashboard');
    Route::get('/states/{countryId}', [LocationController::class, 'states'])->name('admin.ajax.states');
    Route::get('/cities/{stateId}', [LocationController::class, 'cities'])->name('admin.ajax.cities');
});

Route::middleware(['role:User'])->prefix('user')->as('user.')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// Nomod Routes
Route::get('/payment', [PaymentController::class, 'showForm'])->name('payment.form');
Route::post('/payment/create', [PaymentController::class, 'createPayment'])->name('payment.create');
Route::get('/payment/return', [PaymentController::class, 'return'])->name('payment.return');
Route::post('/payment/webhook', [PaymentController::class, 'webhook'])->name('payment.webhook');

Route::get('auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

Route::get('auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);


require __DIR__.'/auth.php';
