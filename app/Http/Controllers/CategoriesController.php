<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoriesController extends Controller
{
    /** 
     * Show Add Category Form
     */
    public function index()
    {
        return view('admin.add-categories');
    }

    /** 
     * Store Category in Database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $slug = Str::slug($request->name);
        $originalSlug = $slug;
        $counter = 1;

        while (Category::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        Category::create([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.category')->with('success', '✅ Category added successfully!');
    }

    /** 
     * Show All Categories
     */
    public function show()
    {
        $categories = Category::latest()->get();
        return view('admin.view-categories', compact('categories'));
    }

    /** 
     * Show Edit Form
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.edit-categories', compact('category'));
    }

    /** 
     * Update Category
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $category = Category::findOrFail($id);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            // delete old image if exists
            if ($imagePath && Storage::exists('public/' . $imagePath)) {
                Storage::delete('public/' . $imagePath);
            }
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name'  => $request->name,
            'slug'  => Str::slug($request->name),
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.categories.view')->with('success', '✅ Category updated successfully!');
    }

    /** 
     * Delete Category
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // delete image from storage if exists
        if ($category->image && Storage::exists('public/' . $category->image)) {
            Storage::delete('public/' . $category->image);
        }

        $category->delete();

        return redirect()->route('admin.categories.view')->with('success', '🗑️ Category deleted successfully!');
    }
}
