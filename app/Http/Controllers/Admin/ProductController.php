<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ProductController extends Controller
{
    /** -------------------------
     * PRODUCT MANAGEMENT
     * ------------------------- */
    public function index()
    {
        $products = Product::with(['categories', 'variants'])->get();
        return view('admin-panel.product-manage.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        $brands = Brand::orderBy('name')->get();
        return view('admin-panel.product-manage.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'categories' => 'nullable|array',
            'brand_id' => 'nullable|exists:brands,id',
        ]);

        $product = Product::create([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'brand_id' => $request->brand_id,
            'is_coupon' => $request->is_coupon ?? 0,
            'process' => $request->process,
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'description' => strip_tags($request->text),
        ]);

        $product->categories()->sync($request->input('categories', []));
        return redirect()->route('admin.product.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get();
        $brands = Brand::orderBy('name')->get();
        $product->load('variants', 'categories', 'brand');
        return view('admin-panel.product-manage.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
        ]);

        $product->update([
            'title' => $validated['title'],
            'price' => $validated['price'],
            'brand_id' => $request->brand_id,
            'is_coupon' => $request->is_coupon,
            'process' => $request->process,
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'description' => strip_tags($request->text),
        ]);

        $product->categories()->sync($request->input('categories', []));

        return redirect()->route('admin.product.index')->with('success', 'Product updated successfully.');
    }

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

    /** -------------------------
     * VARIANT MANAGEMENT
     * ------------------------- */
    // Show all variants of a specific product
    public function variantsManage($product_id)
    {
        $product = Product::with('variants')->findOrFail($product_id);
        return view('admin-panel.product-manage.variants.index', compact('product'));
    }

    // Show form to add new variant
    public function addVariant($product_id)
    {
        $product = Product::findOrFail($product_id);
        return view('admin-panel.product-manage.variants.create', compact('product'));
    }

    // Store new variant
    public function storeVariant(Request $request, $product_id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'inventory' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $variant = new ProductVariant();
        $variant->product_id = $product_id;
        $variant->name = ['en' => $validated['name'], 'ar' => ''];
        $variant->type = ['en' => $validated['type'] ?? '', 'ar' => ''];
        $variant->price = $validated['price'];
        $variant->inventory = $validated['inventory'] ?? 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $variant->image = 'uploads/products/' . $filename;
        }

        $variant->save();

        return redirect()->route('admin.product.variants.manage', $product_id)
            ->with('success', 'Variant added successfully!');
    }

    // Edit variant form
    public function editVariant($product_id, $variant_id)
    {
        $product = Product::findOrFail($product_id);
        $variant = ProductVariant::findOrFail($variant_id);

        return view('admin-panel.product-manage.variants.edit', compact('product', 'variant'));
    }

    // Update variant
    public function updateVariant(Request $request, $product_id, $variant_id)
    {
        $variant = ProductVariant::findOrFail($variant_id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'inventory' => 'nullable|integer|min:0',
            'image' => 'nullable|image|max:2048',
        ]);

        $variant->name = ['en' => $validated['name'], 'ar' => ''];
        $variant->type = ['en' => $validated['type'] ?? '', 'ar' => ''];
        $variant->price = $validated['price'];
        $variant->inventory = $validated['inventory'] ?? 0;

        if ($request->hasFile('image')) {
            if ($variant->image && file_exists(public_path($variant->image))) {
                unlink(public_path($variant->image));
            }
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/products'), $filename);
            $variant->image = 'uploads/products/' . $filename;
        }

        $variant->save();

        return redirect()->route('admin.product.variants.manage', $product_id)
            ->with('success', 'Variant updated successfully!');
    }

    // Delete variant
    public function deleteVariant($product_id, $variant_id)
    {
        $variant = ProductVariant::findOrFail($variant_id);

        if ($variant->image && file_exists(public_path($variant->image))) {
            unlink(public_path($variant->image));
        }

        $variant->delete();

        return redirect()->route('admin.product.variants.manage', $product_id)
            ->with('success', 'Variant deleted successfully!');
    }
}
