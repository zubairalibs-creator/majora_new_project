<?php

namespace App\Http\Controllers\Admin;

use App\Models\Brand;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BrandController extends Controller
{
    /**
     * Display all brands.
     */
    public function index()
    {
        $brands = Brand::latest()->get();
        return view('admin-panel.brands.index', compact('brands'));
    }

    /**
     * Show create form.
     */
    public function create()
    {
        return view('admin-panel.brands.create_edit');
    }

    /**
     * Store a new brand.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        Brand::create([
            'slug' => Str::slug($request->name),
            'name' => $request->name,
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand created successfully.');
    }

    /**
     * Edit form.
     */
    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin-panel.brands.create_edit', compact('brand'));
    }

    /**
     * Update brand.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $brand = Brand::findOrFail($id);
        $brand->update([
            'slug' => Str::slug($request->name),
            'name' => $request->name,
        ]);

        return redirect()->route('admin.brands.index')->with('success', 'Brand updated successfully.');
    }

    /**
     * Delete brand.
     */
    public function destroy($id)
    {
        $brand = Brand::findOrFail($id);
        $brand->delete();

        return redirect()->route('admin.brands.index')->with('success', 'Brand deleted successfully.');
    }
}
