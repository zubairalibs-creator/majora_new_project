<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\SocialLoginController;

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

// 👤 Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 🧭 Admin Routes
Route::middleware(['role:Admin'])->prefix('admin')->as('admin.')->group(function () {
    Route::resource('/countries', CountryController::class);
    Route::resource('/states', StateController::class);
    Route::resource('/cities', CityController::class);

    Route::get('/ajax/states/{country}', [LocationController::class,'states']);
    Route::get('/ajax/cities/{state}', [LocationController::class,'cities']);

    Route::get('/settings', [SettingController::class, 'index'])->name('settings');
    Route::get('/profile', [SettingController::class, 'index'])->name('profile');
    Route::put('/profile/update', [SettingController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [SettingController::class, 'updatePassword'])->name('password.update');
    Route::put('/profile/business', [SettingController::class, 'updateBusinessInfo'])->name('business.update');

    Route::post('orders/{id}/update-status', [OrderController::class, 'status_change'])->name('orders.update-status');
    Route::post('/admin/orders/{id}/send-email', [OrderController::class, 'sendOrderEmail'])
    ->name('admin.orders.send-email');
    Route::get('orders/{id}', [OrderController::class, 'show']);
});



Route::get('auth/google', [SocialLoginController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [SocialLoginController::class, 'handleGoogleCallback']);

Route::get('auth/facebook', [SocialLoginController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('auth/facebook/callback', [SocialLoginController::class, 'handleFacebookCallback']);


require __DIR__.'/auth.php';
