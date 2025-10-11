<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\File;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('parent')->get();
        return view('admin-panel.category-manage.index', compact('categories'));
    }

    public function create()
    {
        $categories = Category::where('status', 1)->get();
        return view('admin-panel.category-manage.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category'  => 'required|string|max:255',
            'parent_id' => 'nullable|integer',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $parentId = $request->filled('parent_id') ? (int)$request->parent_id : null;

        if ($parentId && !Category::where('id', $parentId)->exists()) {
            return redirect()->back()
                ->withErrors(['parent_id' => 'Selected parent category is invalid.'])
                ->withInput();
        }

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $destinationPath = public_path('uploads/categories');
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($destinationPath, $imageName);
        }

        Category::create([
            'business_id' => auth()->user()->business_id ?? 1,
            'parent_id'   => $parentId,
            'category'    => $request->category,
            'status'      => 1,
            'image'       => $imageName,
        ]);

        return redirect()->back()->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        $categories = Category::where('status', 1)->where('id', '!=', $category->id)->get();
        return view('admin-panel.category-manage.edit', compact('category', 'categories'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'category'  => 'required|string|max:255',
            'parent_id' => 'nullable|integer|exists:categories,id',
            'image'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $parentId = $request->filled('parent_id') ? (int)$request->parent_id : null;

        if ($parentId && $parentId == $category->id) {
            return back()->withErrors(['parent_id' => 'A category cannot be its own parent.'])->withInput();
        }

        $imageName = $category->image;

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($imageName && File::exists(public_path('uploads/categories/'.$imageName))) {
                File::delete(public_path('uploads/categories/'.$imageName));
            }

            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('uploads/categories'), $imageName);
        }

        $category->update([
            'parent_id' => $parentId,
            'category'  => $request->category,
            'image'     => $imageName,
        ]);

        return redirect()->route('admin.category.index')->with('success', 'Category updated successfully.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        if ($category->image && File::exists(public_path('uploads/categories/'.$category->image))) {
            File::delete(public_path('uploads/categories/'.$category->image));
        }

        $category->delete();
        return redirect()->route('admin.category.index')->with('success', 'Category dropped successfully!');
    }

    public function status_change($id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status === 1 ? 0 : 1;
        $category->save();

        return redirect()
            ->route('admin.category.index')
            ->with('success', 'Category status updated successfully!');
    }
}
