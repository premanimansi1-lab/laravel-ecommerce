@extends('admin.navbar')

@section('title', 'Add Product')

@section('styles')
<style>
.container {
    max-width: 800px;
    margin: auto;
    padding: 30px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
h1 {
    text-align: center;
    color: #1613ad;
    margin-bottom: 30px;
    text-decoration: underline;
}
label {
    font-weight: bold;
    color: #333;
}
button {
    background-color: #1613ad;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background-color: #f1f0fa;
    color: #1613ad;
    border: 1px solid #1613ad;
}
input[type="text"],
input[type="number"],
select,
textarea,
input[type="file"] {
    width: 100%;
    padding: 10px;
    margin: 8px 0 20px 0;
    border: 1px solid #ccc;
    border-radius: 5px;
    box-sizing: border-box;
    transition: border-color 0.3s ease;
}
input:focus, select:focus, textarea:focus {
    border-color: #1613ad;
    outline: none;
    box-shadow: 0 0 5px rgba(22, 19, 173, 0.2);
}
.alert {
    padding: 15px;
    background-color: #4CAF50;
    color: white;
    margin-bottom: 20px;
    border-radius: 5px;
}
.alert-danger {
    background-color: #f44336;
}
.alert ul {
    margin: 0;
    padding-left: 20px;
}
.alert ul li {
    list-style-type: disc;
}
nav {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #343a40;
    color: white;
    padding: 0.8rem 1rem;
    position: fixed;
    top: 0;
    left: 200px; /* sidebar width */
    right: 0;
    z-index: 1000;
}
.view-btn {
    margin-left: 15px;
    text-decoration: none;
    color: #1613ad;
    font-weight: 300;
    padding: 7px 20px;
    border-radius: 5px;
    border: 1px solid #1613ad;
    background: #f6f7ff;
    transition: all 0.3s ease;
}



</style>
@endsection

@section('content')

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="container mt-5">
    <h1>Add Product</h1>

    <form action="{{ route('admin.product.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="category" class="form-label">Select Category:</label>
            <select name="category_id" id="category" class="form-control" required>
                <option value="">-- Select Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="name">Product Name:</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="price">Price:</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description">Description:</label>
            <textarea name="description" class="form-control" rows="4"></textarea>
        </div>

        <div class="mb-3">
            <label for="image">Product Image:</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit">Add Product</button>
        <a href="{{ route('admin.product.store') }}"></a>
        
        <a href="{{ route('admin.product.view') }}" class="view-btn">View Products</a>
    </form>
</div>

@endsection
