<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Category;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class NavbarData
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cart count
        $cart = session('cart', []);
        $uniqueProductCount = is_array($cart) ? count($cart) : 0;

        // Categories
        $categories = Category::where('status', 1)
            ->orderBy('category', 'asc')
            ->get();

        // Sab views ko share karo
        view()->share('uniqueProductCount', $uniqueProductCount);
        view()->share('categories', $categories);

        return $next($request);
    }
}
