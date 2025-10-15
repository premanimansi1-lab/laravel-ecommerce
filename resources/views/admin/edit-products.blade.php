@extends('admin.navbar')

@section('title', 'Edit Product')

@section('styles')
<style>
    .form-container {
        max-width: 800px;
        margin: 40px auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #1613ad;
        text-decoration: underline;
        margin-bottom: 25px;
    }
    label {
        font-weight: bold;
        margin-bottom: 5px;
        display: block;
    }
    input, select, textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 15px;
    }
    button {
        background-color: #1613ad;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
    }
    button:hover {
        background-color: #f1f0fa;
        color: #1613ad;
        border: 1px solid #1613ad;
    }
    img.preview {
        width: 100px;
        height: 100px;
        object-fit: cover;
        border-radius: 5px;
        margin-bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="form-container">
    <h1>Edit Product</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Product Name</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required>

        <label>Category</label>
        <select name="category_id" required>
            <option value="">-- Select Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <label>Price (₹)</label>
        <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" required>

        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required>

        <label>Description</label>
        <textarea name="description">{{ old('description', $product->description) }}</textarea>

        <label>Product Image</label><br>
        @if($product->image)
            <img src="{{ asset('storage/'.$product->image) }}" class="preview" alt="Product Image"><br>
        @endif
        <input type="file" name="image">

        <button type="submit">Update Product</button>
    </form>
</div>
@endsection
