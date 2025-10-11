<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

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
        return view('admin-panel.product-manage.create', compact('categories'));
    }

    // Store product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_coupon' => 'nullable|boolean',
            'process' => 'nullable|string|max:255',
            'variety' => 'nullable|string|max:255',
            'length' => 'nullable|string|max:50',
            'width' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:50',
            'text' => 'nullable|string',
            'categories' => 'nullable|array', // Corrected to array
            'categories.*' => 'integer|exists:categories,id', // Ensure IDs exist
            'variants_data' => 'nullable|json',
        ]);

        // Create product
        $product = Product::create([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'is_coupon' => $validated['is_coupon'] ?? 0,
            'process' => $validated['process'],
            'variety' => $validated['variety'],
            'length' => $validated['length'],
            'width' => $validated['width'],
            'height' => $validated['height'],
            'description' => $validated['text'],
        ]);

        // Sync categories
        $categoryIds = $request->input('categories', []);
        $product->categories()->sync($categoryIds);

        // Handle variants
        $variants = json_decode($request->variants_data, true) ?? [];
        foreach ($variants as $index => $variant) {
            if (!isset($variant['type']['en'], $variant['name']['en'], $variant['price'], $variant['inventory'])) continue;

            $imageName = null;
            if ($request->hasFile("variants.$index.image")) {
                $imageName = $request->file("variants.$index.image")->store('products/variants', 'public');
            }

            $product->variants()->create([
                'type' => $variant['type'],
                'name' => $variant['name'],
                'price' => $variant['price'],
                'inventory' => $variant['inventory'],
                'image' => $imageName,
            ]);
        }

        return redirect()->route('admin.product.index')->with('success', 'Product created successfully.');
    }

    // Show edit form
    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get(); // Only active categories
        $product->load('variants', 'categories');
        return view('admin-panel.product-manage.edit', compact('product', 'categories'));
    }

    // Update product
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_coupon' => 'nullable|boolean',
            'process' => 'nullable|string|max:255',
            'variety' => 'nullable|string|max:255',
            'length' => 'nullable|string|max:50',
            'width' => 'nullable|string|max:50',
            'height' => 'nullable|string|max:50',
            'text' => 'nullable|string',
            'categories' => 'nullable|array',
            'categories.*' => 'integer|exists:categories,id',
            'variants_data' => 'nullable|json',
        ]);

        $product->update([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'is_coupon' => $validated['is_coupon'] ?? 0,
            'process' => $validated['process'],
            'variety' => $validated['variety'],
            'length' => $validated['length'],
            'width' => $validated['width'],
            'height' => $validated['height'],
            'description' => $validated['text'],
        ]);

        // Sync categories
        $product->categories()->sync($request->input('categories', []));

        // Update variants
        $product->variants()->delete();
        $variants = json_decode($request->variants_data, true) ?? [];
        foreach ($variants as $index => $variant) {
            if (!isset($variant['type']['en'], $variant['name']['en'], $variant['price'], $variant['inventory'])) continue;

            $imageName = null;
            if ($request->hasFile("variants.$index.image")) {
                $imageName = $request->file("variants.$index.image")->store('products/variants', 'public');
            }

            $product->variants()->create([
                'type' => $variant['type'],
                'name' => $variant['name'],
                'price' => $variant['price'],
                'inventory' => $variant['inventory'],
                'image' => $imageName,
            ]);
        }

        return redirect()->route('admin.product.index')->with('success', 'Product updated successfully.');
    }

    // Delete product
    public function destroy(Product $product)
    {
        foreach ($product->variants as $variant) {
            if ($variant->image) Storage::disk('public')->delete($variant->image);
        }
        $product->variants()->delete();
        $product->categories()->detach();
        $product->delete();
        
        return redirect()->route('admin.product.index')->with('success', 'Product deleted successfully.');
    }
}
