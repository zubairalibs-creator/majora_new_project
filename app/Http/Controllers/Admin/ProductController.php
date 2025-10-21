<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ProductReview;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display all products
    public function index()
    {
        $products = Product::with(['categories', 'variants'])->get();
        return view('admin-panel.product-manage.index', compact('products'));
    }

    // Show create product form
    public function create()
    {
        $categories = Category::where('status', 1)->get(); // Only active categories
        $brands = Brand::orderBy('name')->get();
        return view('admin-panel.product-manage.create', compact('categories', 'brands'));
    }

    public function show(Product $product)
    {
        return view('admin-panel.product-manage.index', compact('product'));
    }

    // Store product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_coupon' => 'nullable|boolean',
            'process' => 'nullable|string|max:255',
            'length' => 'nullable|string|max:50',
            'width' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:50',
            'text' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
            'variants' => 'nullable|array', // <-- use same input as update
            'variants.*.name' => 'nullable|string|max:255',
            'variants.*.type' => 'nullable|string|max:255',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.inventory' => 'nullable|integer|min:0',
            'variants.*.image' => 'nullable|file|image|max:2048',
            'brand_id' => 'nullable|exists:brands,id',
        ]);

        $product = Product::create([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'is_coupon' => $validated['is_coupon'] ?? 0,
            'process' => $validated['process'],
            'length' => $validated['length'],
            'width' => $validated['width'],
            'height' => $validated['height'],
            'description' => $validated['text'],
            'brand_id' => $validated['brand_id'] ?? null,
        ]);

        $product->categories()->sync($request->input('categories', []));

        // Handle variants
        $variants = $request->input('variants', []);
        foreach ($variants as $key => $variantData) {
            if (empty($variantData['name']) && empty($variantData['type']) && empty($variantData['price'])) continue;

            $variant = new ProductVariant();
            $variant->product_id = $product->id;
            $variant->name = ['en' => $variantData['name'] ?? '', 'ar' => ''];
            $variant->type = ['en' => $variantData['type'] ?? '', 'ar' => ''];
            $variant->price = $variantData['price'] ?? 0;
            $variant->inventory = $variantData['inventory'] ?? 0;

            // Image handling (just like update)
            if ($request->hasFile("variants.$key.image")) {
                $file = $request->file("variants.$key.image");
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/products'), $filename);
                $variant->image = 'uploads/products/' . $filename;
            }

            $variant->save();
        }

        return redirect()->route('admin.product.index')->with('success', 'Product created successfully.');
    }


    // Show edit form
    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get(); // Only active categories
        $brands = Brand::orderBy('name')->get();
        $product->load('variants', 'categories', 'brand');
        return view('admin-panel.product-manage.edit', compact('product', 'categories', 'brands'));
    }

    // Update product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_coupon' => 'nullable|boolean',
            'process' => 'nullable|string|max:255',
            'length' => 'nullable|string|max:50',
            'width' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:50',
            'text' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
            'variants' => 'nullable|array',
            'variants.*.id' => 'nullable|integer|exists:product_variants,id',
            'variants.*.name' => 'nullable|string|max:255',
            'variants.*.type' => 'nullable|string|max:255',
            'variants.*.price' => 'nullable|numeric|min:0',
            'variants.*.inventory' => 'nullable|integer|min:0',
            'brand_id' => 'nullable|exists:brands,id',
        ]);

        // Update main product
        $product->update([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'is_coupon' => $validated['is_coupon'] ?? 0,
            'process' => $validated['process'],
            'length' => $validated['length'],
            'width' => $validated['width'],
            'height' => $validated['height'],
            'description' => $validated['text'],
            'brand_id' => $validated['brand_id'] ?? null,
        ]);

        $product->categories()->sync($request->input('categories', []));

        // Handle variants
        $variants = $request->input('variants', []);

        foreach ($variants as $key => $variantData) {
            if (empty($variantData['name']) && empty($variantData['type']) && empty($variantData['price'])) continue;

            $variant = !empty($variantData['id'])
                ? ProductVariant::findOrFail($variantData['id'])
                : new ProductVariant();

            $variant->product_id = $product->id;
            $variant->name = ['en' => $variantData['name'] ?? '', 'ar' => ''];
            $variant->type = ['en' => $variantData['type'] ?? '', 'ar' => ''];
            $variant->price = $variantData['price'] ?? 0;
            $variant->inventory = $variantData['inventory'] ?? 0;

            // Image handling
            if ($request->hasFile("variants.$key.image")) {
                // Delete old image if exists
                if ($variant->image && file_exists(public_path($variant->image))) {
                    unlink(public_path($variant->image));
                }
                $file = $request->file("variants.$key.image");
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/products'), $filename);
                $variant->image = 'uploads/products/' . $filename;
            }

            $variant->save();
        }

        return redirect()->route('admin.product.index')->with('success', 'Product updated successfully!');
    }

    // Delete product
    public function destroy(Product $product)
    {
        foreach ($product->variants as $variant) {
            if ($variant->image && file_exists(public_path($variant->image))) {
                unlink(public_path($variant->image));
            }
        }
        $product->variants()->delete();
        $product->categories()->detach();
        $product->delete();
        
        return redirect()->route('admin.product.index')->with('success', 'Product deleted successfully.');
    }
}
