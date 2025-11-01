<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\Newsletter;
use Illuminate\Http\Request;
use App\Models\ContactMessage;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', 1)->get();
        $brands = Brand::orderBy('name', 'asc')->get();

        $productsQuery = Product::with('variants');

        $selectedBrand = null;
        if ($request->filled('brand')) {
            $selectedBrand = Brand::where('slug', $request->brand)->first();
            if ($selectedBrand) {
                $productsQuery->where('brand_id', $selectedBrand->id);
            }
        }

        $products = $productsQuery->get()->map(function ($product) {
            $product->variant_image = optional($product->variants->first())->image;
            $product->makeHidden(['variants', 'categories', 'faqs', 'reviews']);
            return $product;
        });

        // ✅ Latest Reviews (2)
        $customerReviews = DB::table('product_reviews')
            ->join('users', 'product_reviews.user_id', '=', 'users.id')
            ->leftJoin('user_details', 'users.id', '=', 'user_details.user_id')
            ->select('product_reviews.*', 'users.name as user_name', 'user_details.profile_image')
            ->orderByDesc('product_reviews.created_at')
            ->take(2)
            ->get();

        // ✅ Latest Testimonials (4)
        $testimonials = DB::table('product_reviews')
            ->join('users', 'product_reviews.user_id', '=', 'users.id')
            ->leftJoin('user_details', 'users.id', '=', 'user_details.user_id')
            ->select('product_reviews.*', 'users.name as user_name', 'user_details.profile_image')
            ->orderByDesc('product_reviews.created_at')
            ->take(4)
            ->get();

        return view('home.index', compact(
            'categories', 'brands', 'products', 'selectedBrand',
            'customerReviews', 'testimonials'
        ));
    }

    public function categoryPage(Request $request, $id = null)
    {
        $brands = Brand::orderBy('name')->get();
        $categories = Category::where('status', 1)->get();
        $allCategories = Category::where('status', 1)->get(); // ✅ sidebar filter ke liye

        $query = Product::with('variants');

        $brand = null;
        $category = null;

        // ✅ Category filter
        if ($id) {
            $category = Category::find($id);
            if ($category) {
                $query->whereHas('categories', fn($q) => $q->where('categories.id', $id));
            }
        } elseif ($request->filled('category_id')) {
            $id = $request->category_id;
            $category = Category::find($id);
            if ($category) {
                $query->whereHas('categories', fn($q) => $q->where('categories.id', $id));
            }
        }

        // ✅ Brand filter
        if ($request->filled('brand')) {
            $brand = Brand::where('slug', $request->brand)->first();
            if ($brand) {
                $query->where('brand_id', $brand->id);
            }
        }

        // ✅ Variant filters (Color, Size, Style)
        if ($request->filled('color')) {
            $query->whereHas('variants', fn($q) => $q->where('type', 'Color')->where('name', $request->color));
        }

        if ($request->filled('size')) {
            $query->whereHas('variants', fn($q) => $q->where('type', 'Size')->where('name', $request->size));
        }

        if ($request->filled('style')) {
            $styles = (array) $request->style;
            $query->whereHas('variants', fn($q) => $q->where('type', 'Style')->whereIn('name', $styles));
        }

        // ✅ Price filter
        if ($request->filled('min_price') && $request->filled('max_price')) {
            $query->whereBetween('price', [$request->min_price, $request->max_price]);
        }

        // ✅ Sorting
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'high_low':
                    $query->orderBy('price', 'desc');
                    break;
                case 'newest':
                    $query->orderBy('created_at', 'desc');
                    break;
                default:
                    // default popular (optional future)
                    break;
            }
        }

        $products = $query->get()->map(function ($product) {
            $product->variant_image = optional($product->variants->first())->image;
            $product->makeHidden(['variants', 'categories', 'faqs', 'reviews']);
            return $product;
        });

        // ✅ Fetch all variants for sidebar filters
        $allVariants = ProductVariant::query();

        if ($category) {
            $allVariants->whereHas('product.categories', fn($q) => $q->where('categories.id', $category->id));
        }
        if ($brand) {
            $allVariants->whereHas('product', fn($q) => $q->where('brand_id', $brand->id));
        }

        $allVariants = $allVariants->get();

        $colors = $allVariants->where('type', 'Color')->pluck('name')->unique()->values();
        $sizes = $allVariants->where('type', 'Size')->pluck('name')->unique()->values();
        $dressStyles = $allVariants->where('type', 'Style')->pluck('name')->unique()->values();

        return view('home.category', compact(
            'brands', 'categories', 'products', 'brand', 'category',
            'colors', 'sizes', 'dressStyles', 'allCategories'
        ));
    }

    public function showProduct($id)
    {
        $product = Product::with(['categories', 'variants', 'faqs', 'reviews'])->findOrFail($id);
        $product->variant_image = optional($product->variants->first())->image;

        $relatedProducts = Product::whereHas('categories', function ($query) use ($product) {
            $query->whereIn('categories.id', $product->categories->pluck('id'));
        })
        ->where('id', '!=', $product->id)
        ->with('variants')
        ->take(4)
        ->get()
        ->map(function($related) {
            $related->variant_image = optional($related->variants->first())->image;
            $related->makeHidden(['variants', 'categories', 'faqs', 'reviews']);
            return $related;
        });

        return view('home.product', compact('product', 'relatedProducts'));
    }

    public function checkout()
    {
        return view('home.checkout');
    }

    public function subscribeNewsletter(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create(['email' => $request->email]);

        return back()->with('success', 'Thank you for subscribing!');
    }

    public function about()
    {
        return view('home.about');
    }

    public function contact()
    {
        return view('home.contact');
    }

    public function search(Request $request)
    {
        try {
            $query = $request->get('query');

            if (!$query) {
                return response()->json([]);
            }

            // ✅ Search products + load variants safely
            $products = Product::with('variants')
                ->where('product_name', 'like', "%{$query}%")
                ->orWhere('description', 'like', "%{$query}%")
                ->take(10)
                ->get();

            // ✅ Format results safely
            $results = $products->map(function ($product) {
                $variantImage = optional($product->variants->first())->image;
                return [
                    'id' => $product->id,
                    'product_name' => $product->product_name,
                    'price' => $product->price ?? 'N/A',
                    'image' => $variantImage ?? 'no-image.jpg',
                ];
            });

            return response()->json($results);
        } catch (\Exception $e) {
            // Log the real issue
            \Log::error('Search error: '.$e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

}
