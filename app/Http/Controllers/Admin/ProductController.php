<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Display list of products
    public function index()
    {
        $products = Product::with(['categories', 'variants'])->get();
        return view('admin-panel.product-manage.index', compact('products'));
    }

    // Show form to create product
    public function create()
    {
        $categories = Category::all();
        return view('admin-panel.product-manage.create', compact('categories'));
    }

    // Store product
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'is_coupon' => 'nullable|boolean',
            'process' => 'nullable|string',
            'variety' => 'nullable|string',
            'length' => 'nullable|string',
            'width' => 'nullable|string',
            'height' => 'nullable|string',
            'text' => 'nullable|string',
            'categories' => 'nullable|string',
            'variants_data' => 'nullable|string',
        ]);

        // Debug request data
        \Log::info('Store Request Data:', $request->all());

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

        // Handle categories
        $categoryIds = [];
        if ($request->filled('categories')) {
            $categoriesInput = $request->input('categories');
            $categories = [];

            // Try parsing as JSON
            $categoriesJson = is_string($categoriesInput) ? json_decode($categoriesInput, true) : $categoriesInput;
            if (is_array($categoriesJson)) {
                $categories = array_map(fn($cat) => is_array($cat) && isset($cat['value']) ? trim($cat['value']) : trim($cat), $categoriesJson);
            } else {
                $categories = array_map('trim', explode(',', $categoriesInput));
            }

            foreach (array_filter($categories) as $name) {
                $category = Category::firstOrCreate(['category' => $name]);
                $categoryIds[] = $category->id;
            }
        }
        $product->categories()->sync($categoryIds);

        // Save product variants
        $variants = json_decode($request->variants_data, true) ?? [];
        foreach ($variants as $index => $variant) {
            $imageName = null;
            if (isset($request->variants[$index]['image']) && $request->file("variants.$index.image")) {
                $file = $request->file("variants.$index.image");
                $imageName = $file->store('products/variants', 'public');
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

    // Show form to edit product
    public function edit(Product $product)
    {
        $categories = Category::all();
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
            'process' => 'nullable|string',
            'variety' => 'nullable|string',
            'length' => 'nullable|string',
            'width' => 'nullable|string',
            'height' => 'nullable|string',
            'text' => 'nullable|string',
            'categories' => 'nullable|string',
            'variants_data' => 'nullable|string',
        ]);

        // Debug request data
        \Log::info('Update Request Data:', $request->all());

        // Update product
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

        // Handle categories
        $categoryIds = [];
        if ($request->filled('categories')) {
            $categoriesInput = $request->input('categories');
            $categories = [];

            // Try parsing as JSON
            $categoriesJson = is_string($categoriesInput) ? json_decode($categoriesInput, true) : $categoriesInput;
            if (is_array($categoriesJson)) {
                $categories = array_map(fn($cat) => is_array($cat) && isset($cat['value']) ? trim($cat['value']) : trim($cat), $categoriesJson);
            } else {
                $categories = array_map('trim', explode(',', $categoriesInput));
            }

            foreach (array_filter($categories) as $name) {
                $category = Category::firstOrCreate(['category' => $name]);
                $categoryIds[] = $category->id;
            }
        }
        $product->categories()->sync($categoryIds);

        // Update variants
        $product->variants()->delete(); // Clear existing variants
        $variants = json_decode($request->variants_data, true) ?? [];
        foreach ($variants as $index => $variant) {
            $imageName = null;
            if (isset($request->variants[$index]['image']) && $request->file("variants.$index.image")) {
                $file = $request->file("variants.$index.image");
                $imageName = $file->store('products/variants', 'public');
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
            if ($variant->image) {
                Storage::disk('public')->delete($variant->image);
            }
        }
        $product->delete();
        return redirect()->route('admin.product.index')->with('success', 'Product deleted successfully.');
    }
}