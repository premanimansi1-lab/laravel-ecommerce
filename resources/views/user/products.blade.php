@extends('user.navbar')

@section('title', $category->name . ' Products')

@section('content')
<div class="container" style="padding:40px;">
    <h2>{{ $category->name }}</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;">
        @forelse ($products as $product)
            <div style="background:white;padding:20px;border-radius:8px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">
                <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/default-product.jpg') }}" style="width:100%;height:200px;object-fit:cover;">
                <h3>{{ $product->name }}</h3>
                <p>₹{{ $product->price }}</p>
            </div>
        @empty
            <p>No products found in this category.</p>
        @endforelse
    </div>
</div>
@endsection
