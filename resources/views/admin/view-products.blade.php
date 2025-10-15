@extends('admin.navbar')

@section('title', 'View Products')

@section('styles')
<style>
    h1 {
        color: #1613ad;
        text-align: center;
        font-weight: bold;
        margin-bottom: 30px;
        text-decoration: underline;
    }
    .table-container {
        max-width: 1000px;
        margin: 30px auto;
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    table {
        width: 100%;
        border-collapse: collapse;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: left;
        font-size: 15px;
    }
    th {
        background-color: #1613ad;
        color: white;
    }
    tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    img {
        border-radius: 5px;
        width: 80px;
        height: 80px;
        object-fit: cover;
    }
    .btn {
        background-color: #1613ad;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        font-size: 14px;
    }
    .btn:hover {
        background-color: #f1f0fa;
        color: #1613ad;
        border: 1px solid #1613ad;
    }
</style>
@endsection

@section('content')
<div class="table-container">
    <h1>All Products</h1>

    <a href="{{ route('admin.product.add') }}" class="btn mb-3">➕ Add New Product</a>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category</th>
                <th>Product Name</th>
                <th>Price (₹)</th>
                <th>Stock</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->category ? $product->category->name : 'N/A' }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ number_format($product->price, 2) }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>
                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image">
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn">Edit</a>

                        <a href="{{ route('admin.products.destroy', $product->id) }}" class="btn" onclick="return confirm('Are you sure you want to delete this product?');">Delete</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">No products found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
