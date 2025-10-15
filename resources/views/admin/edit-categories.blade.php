@extends('admin.navbar')

@section('title', 'Edit Category')

@section('styles')
<style>
    .form-container {
        max-width: 700px;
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
        color: #333;
    }
    input[type="text"], input[type="file"] {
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
        font-size: 16px;
    }
    button:hover {
        background-color: #f1f0fa;
        color: #1613ad;
        border: 1px solid #1613ad;
    }
    .back-btn {
        background-color: #f1f0fa;
        color: #1613ad;
        border: 1px solid #1613ad;
        padding: 10px 15px;
        border-radius: 5px;
        text-decoration: none;
        margin-left: 10px;
    }
    .back-btn:hover {
        background-color: #1613ad;
        color: white;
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
    <h1>Edit Category</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <label>Category Name</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required>

        <label>Category Image</label><br>
        @if($category->image)
            <img src="{{ asset('storage/'.$category->image) }}" class="preview" alt="Category Image"><br>
        @endif
        <input type="file" name="image">

        <button type="submit">Update Category</button>
        <a href="{{ route('admin.categories.view') }}" class="back-btn">Back to Categories</a>
    </form>
</div>
@endsection
