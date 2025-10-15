@extends('admin.navbar')

@section('title', 'Add Category')

@section('styles')
<style>
    .container {
        max-width: 700px;
        margin: 40px auto;
        background: #ffffff;
        padding: 35px;
        border-radius: 10px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    h1 {
        color: #1613ad;
        font-weight: bold;
        text-align: center;
        margin-bottom: 30px;
        text-decoration: underline;
    }

    label {
        font-weight: 600;
        color: #333;
        margin-bottom: 8px;
        display: block;
    }

    input[type="text"],
    input[type="file"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 5px;
        margin-bottom: 20px;
        box-sizing: border-box;
        transition: border-color 0.3s ease;
    }

    input:focus {
        border-color: #1613ad;
        outline: none;
        box-shadow: 0 0 4px rgba(22, 19, 173, 0.2);
    }

    .btn-primary {
        background-color: #1613ad;
        color: white;
        border: none;
        padding: 10px 25px;
        border-radius: 5px;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    .btn-primary:hover {
        background-color: #ffffff;
        color: #1613ad;
        border: 1px solid #1613ad;
    }

    .category-link {
        margin-left: 15px;
        text-decoration: none;
        color: #1613ad;
        font-weight: 600;
        padding: 10px 20px;
        border-radius: 5px;
        border: 1px solid #1613ad;
        background: #f6f7ff;
        transition: all 0.3s ease;
    }

    .category-link:hover {
        background-color: #1613ad;
        color: white;
    }

    .alert-success {
        background-color: #d1e7dd;
        color: #0f5132;
        border: 1px solid #badbcc;
        border-radius: 8px;
        font-weight: 500;
        padding: 15px 20px;
        margin-bottom: 20px;
        text-align: center;
    }
</style>
@endsection

@section('content')

{{-- ✅ Success Message --}}
@if (session('success'))
    <div class="alert-success">
        <strong>✅ Success!</strong> {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="container">
    <h1>Add Category</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Category Name --}}
        <div class="mb-3">
            <label for="category_name" class="form-label">Category Name:</label>
            <input type="text" id="category_name" name="name" required>
        </div>

        {{-- Category Image --}}
        <div class="mb-3">
            <label for="category_image" class="form-label">Upload Image:</label>
            <input type="file" id="category_image" name="image" accept="image/*">
        </div>

        {{-- Buttons --}}
        <div class="d-flex justify-content-center">
            <button type="submit" class="btn-primary">Add Category</button>
            <a href="{{ route('admin.categories.view') }}" class="category-link">View Categories</a>
        </div>
    </form>
</div>
@endsection
