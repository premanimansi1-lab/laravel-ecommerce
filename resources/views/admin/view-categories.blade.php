@extends('admin.navbar')

@section('title', 'View Categories')

@section('styles')
<style>
    .container {
        max-width: 1000px;
        margin: 30px auto;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    h1 {
        color: #1613ad;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
        text-decoration: underline;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 12px;
        text-align: center;
    }

    th {
        background-color: #1613ad;
        color: white;
        font-weight: bold;
    }

    tr:nth-child(even) {
        background-color: #f9f9f9;
    }

    img {
        border-radius: 5px;
        object-fit: cover;
    }

    .btn {
        display: inline-block;
        background-color: #1613ad;
        color: white;
        padding: 6px 12px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
        text-decoration: none;
        margin: 2px;
        transition: 0.3s;
    }

    .btn:hover {
        background-color: #f1f0fa;
        color: #1613ad;
        border: 1px solid #1613ad;
    }

    .add-btn {
        background-color: #198754;
        margin-bottom: 20px;
    }

    .add-btn:hover {
        background-color: #e9f8ee;
        color: #198754;
        border: 1px solid #198754;
    }

</style>
@endsection

@section('content')
<div class="container mt-4">
    <h1>Categories</h1>

    {{-- Add Category Button --}}
    <a href="{{ route('admin.category') }}" class="btn add-btn">+ Add New Category</a>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="alert alert-success mt-2">
            {{ session('success') }}
        </div>
    @endif

    {{-- Categories Table --}}
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Category Name</th>
                <th>Image</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->id }}</td>
                    <td>{{ $category->name }}</td>
                    <td>
                        @if ($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" width="80" height="80" alt="Category Image">
                        @else
                            <span style="color: gray;">No Image</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn" onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align:center; color:gray;">No categories found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
