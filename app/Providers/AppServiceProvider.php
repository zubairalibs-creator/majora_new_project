<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('*', function ($view) {
            $cart = session('cart', []);
            $uniqueProductCount = is_array($cart) ? count($cart) : 0;
            // $uniqueProductCount = count($cart);

            $categories = Category::where('status', 1)
                ->orderBy('category', 'asc')
                ->get();

            $view->with([
                'uniqueProductCount' => $uniqueProductCount,
                'categories' => $categories,
            ]);
        });
    }
}
