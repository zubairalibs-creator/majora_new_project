<?php

namespace App\Providers;

use App\Models\Category;
use Illuminate\Support\Facades\View;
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
            // ✅ Cart item count
            $cart = session('cart', []);
            $uniqueProductCount = count($cart);

            // ✅ Categories for navbar (use 'category' column)
            $categories = Category::where('status', 1)
                ->orderBy('category', 'asc')
                ->get();

            // ✅ Pass both to all views
            $view->with([
                'uniqueProductCount' => $uniqueProductCount,
                'categories' => $categories,
            ]);
        });
    }
}
