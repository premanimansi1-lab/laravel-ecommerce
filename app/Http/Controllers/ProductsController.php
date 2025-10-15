<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductsController extends Controller
{
    public function create()
    {
        // sabhi categories dropdown ke liye fetch karo
        $categories = Category::all();
        return view('admin.add-product', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'slug'        => Str::slug($request->name),
            'price'       => $request->price,
            'description' => $request->description,
            'image'       => $imagePath,
        ]);

        return redirect()->back()->with('success', 'Product added successfully!');
    }
    public function show()
    {
        $products = Product::with('category')->get(); // category relation ke saath data fetch
        return view('admin.view-products', compact('products'));
    }

    public function edit($id)
{
    $product = Product::findOrFail($id);
    $categories = Category::all();
    return view('admin.edit-products', compact('product', 'categories'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'category_id' => 'required|exists:categories,id',
        'description' => 'nullable|string',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    $product = Product::findOrFail($id);

    // handle image update
    if ($request->hasFile('image')) {
        // delete old image if exists
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        $imagePath = $request->file('image')->store('products', 'public');
    } else {
        $imagePath = $product->image;
    }

    // update product
    $product->update([
        'name' => $request->name,
        'slug' => \Str::slug($request->name),
        'price' => $request->price,
        'stock' => $request->stock,
        'category_id' => $request->category_id,
        'description' => $request->description,
        'image' => $imagePath,
    ]);

    return redirect()->route('admin.product.view')->with('success', 'Product updated successfully!');
}
public function destroy($id)
{
    $product = Product::findOrFail($id);

    // delete image if exists
    if ($product->image && \Storage::disk('public')->exists($product->image)) {
        \Storage::disk('public')->delete($product->image);
    }

    $product->delete();

    return redirect()->route('admin.product.view')->with('success', 'Product deleted successfully!');

}
    public function productsByCategory($slug)
    {
        $category = \App\Models\Category::where('slug', $slug)->firstOrFail();
        $products = \App\Models\Product::where('category_id', $category->id)->get();

        return view('user.products', compact('category', 'products'));
    }
}
