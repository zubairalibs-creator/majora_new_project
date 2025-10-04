<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product; // Model ka name Product ho
use App\Models\Category;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('admin-panel.product-manage.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin-panel.product-manage.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $destinationPath = public_path('uploads/products');
            if (!file_exists($destinationPath)) mkdir($destinationPath, 0755, true);
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
        }

        Product::create([
            'business_id' => auth()->user()->business_id ?? 1,
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'price'       => $request->price,
            'description' => $request->description,
            'status'      => 1, // default active
            'image'       => $imageName,
        ]);

        return redirect()->route('product.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', 1)->get();
        return view('admin-panel.product-manage.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'description' => 'nullable|string',
        ]);

        $imageName = $product->image;

        if ($request->hasFile('image')) {
            if ($imageName && file_exists(public_path('uploads/products/'.$imageName))) {
                unlink(public_path('uploads/products/'.$imageName));
            }
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/products'), $imageName);
        }

        $product->update([
            'category_id' => $request->category_id,
            'title'       => $request->title,
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imageName,
        ]);

        return redirect()->route('product.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('uploads/products/'.$product->image))) {
            unlink(public_path('uploads/products/'.$product->image));
        }

        $product->delete();
        return redirect()->route('product.index')->with('success', 'Product deleted successfully.');
    }

    /**
     * Status change (toggle) similar to CategoryController
     */
    public function status_change($id)
    {
        $product = Product::findOrFail($id);
        $product->status = $product->status === 1 ? 0 : 1;
        $product->save();

        return redirect()->route('product.index')->with('success', 'Product status updated successfully!');
    }
}
