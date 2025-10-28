<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\Admin\CityController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\ProductFaqController;
use App\Http\Controllers\Admin\ProductReviewController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Protect routes with Sanctum
Route::middleware(['web', 'auth'])->group(function () {

        // Admin routes
        Route::middleware(['role:Admin'])->prefix('admin')->as('admin.')->group(function () {

                // 🌍 Location Management
                Route::resource('countries', CountryController::class);
                Route::resource('states', StateController::class);
                Route::resource('cities', CityController::class);
      
                // ⚙️ Admin Settings / Profile
                Route::get('/settings', [SettingController::class, 'index'])->name('settings');
                Route::get('/profile', [SettingController::class, 'index'])->name('profile');
                Route::put('/profile/update', [SettingController::class, 'updateProfile'])->name('profile.update');
                Route::put('/profile/password', [SettingController::class, 'updatePassword'])->name('password.update');
                Route::put('/profile/business', [SettingController::class, 'updateBusinessInfo'])->name('business.update');

                // 🛒 Categories
                Route::resource('category', CategoryController::class);
                Route::get('category/status/change/{id}', [CategoryController::class, 'status_change'])
                ->name('category.status_change');

                // 👥 Customers
                Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
                Route::get('customers/{customer}/orders', [CustomerController::class, 'orders'])->name('customers.orders');
                Route::get('reports/top-customers', [CustomerController::class, 'topCustomers'])->name('reports.top-customers');

                // 🏷️ Products
                Route::resource('product', ProductController::class);
                Route::get('admin.product/status/change/{id}', [ProductController::class, 'status_change'])
                ->name('product.status_change');

                // 🧩 Product Variants
                Route::prefix('product/{product}')->group(function () {
                        Route::get('/variants', [ProductController::class, 'variantsManage'])->name('product.variants.manage'); // index
                        Route::get('/variants/add', [ProductController::class, 'addVariant'])->name('product.variants.add'); // create
                        Route::post('/variants', [ProductController::class, 'storeVariant'])->name('product.variants.store'); // store
                        Route::get('/variants/{variant}/edit', [ProductController::class, 'editVariant'])->name('product.variants.edit'); // edit
                        Route::put('/variants/{variant}', [ProductController::class, 'updateVariant'])->name('product.variants.update'); // update
                        Route::delete('/variants/{variant}', [ProductController::class, 'deleteVariant'])->name('product.variants.delete'); // delete
                });

                // 📝 Product Reviews (Admin)
                Route::get('reviews', [ProductReviewController::class, 'allReviews'])->name('product.reviews.index');
                Route::delete('product/reviews/{id}', [ProductReviewController::class, 'destroy'])->name('product.reviews.destroy');

                // Brands 
                Route::resource('brands', BrandController::class);
                
                // 🧾 Orders
                Route::resource('orders', OrderController::class);
                Route::post('orders/{id}/update-status', [OrderController::class, 'status_change'])
                ->name('orders.update-status');
                Route::post('orders/{id}/send-email', [OrderController::class, 'sendOrderEmail'])
                ->name('orders.send-email');

                // Reports
                Route::get('/reports/sales', [ReportController::class, 'salesAnalytics'])->name('reports.sales');

                // 🎟️ Coupons
                Route::resource('coupons', CouponController::class);
                Route::get('coupons/{id}/status-change', [CouponController::class, 'status_change'])
                ->name('coupons.status_change');

                // 📝 Prdouct Faqs
                Route::get('{product}/faqs/manage', [ProductFaqController::class, 'manage'])->name('product.faqs.manage');
                Route::get('{product}/faqs/create', [ProductFaqController::class, 'create'])->name('product.faqs.create');
                Route::post('{product}/faqs', [ProductFaqController::class, 'store'])->name('product.faqs.store');
                Route::get('faqs/{faq}/edit', [ProductFaqController::class, 'edit'])->name('product.faqs.edit');
                Route::put('faqs/{faq}', [ProductFaqController::class, 'update'])->name('product.faqs.update');
                Route::delete('faqs/{faq}', [ProductFaqController::class, 'destroy'])->name('product.faqs.destroy');

                // Newsletter subscribers table
                Route::get('/newsletter', [NewsletterController::class, 'index'])->name('newsletter.index');
                Route::delete('/newsletter/{id}', [NewsletterController::class, 'destroy'])->name('newsletter.destroy');
                Route::get('/newsletter/send-mail', [NewsletterController::class, 'sendMail'])->name('newsletter.sendMail');

        });

        // AJAX endpoints for dependent dropdowns
        Route::get('/states/{countryId}', [LocationController::class, 'states'])->name('ajax.states');
        Route::get('/cities/{state}', [LocationController::class, 'cities'])->name('ajax.cities');


        // Employee routes
        Route::middleware(['role:User'])->prefix('user')->as('user.')->group(function () {

                // 👤 Profile
                Route::get('/profile', [UserController::class, 'edit'])->name('profile.edit');
                Route::put('/profile', [UserController::class, 'update'])->name('profile.update');
                Route::delete('/profile', [UserController::class, 'destroy'])->name('profile.destroy');
                Route::put('/password/update', [UserController::class, 'updatePassword'])->name('password.update');

                // 🧾 Orders
                Route::get('/orders', [UserController::class, 'webOrders'])->name('orders.index');
                Route::get('/orders/{id}/json', [UserController::class, 'orderDetailsJson'])->name('orders.show.json'); 
                Route::get('/orders/{id}/tracking', [UserController::class, 'orderTracking'])->name('orders.tracking'); 
        });

});
