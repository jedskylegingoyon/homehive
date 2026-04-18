@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            <div class="card card-hover">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="border-radius: 15px;">
                @else
                    <div class="bg-secondary d-flex align-items-center justify-content-center" style="height: 400px; border-radius: 15px;">
                        <i class="fas fa-image fa-5x text-white"></i>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Product Details -->
        <div class="col-md-6">
            <h1 class="fw-bold mb-3">{{ $product->name }}</h1>
            <div class="mb-3">
                @if($product->compare_price)
                    <span class="price display-6">₱{{ number_format($product->price, 2) }}</span>
                    <span class="old-price ms-2">₱{{ number_format($product->compare_price, 2) }}</span>
                    <span class="badge bg-danger ms-2">-{{ $product->discount_percentage }}%</span>
                @else
                    <span class="price display-6">₱{{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            
            <div class="mb-4">
                <h5>Description</h5>
                <p class="text-muted">{{ $product->description }}</p>
            </div>
            
            <div class="mb-4">
                <h5>Availability</h5>
                @if($product->stock_quantity > 0)
                    <span class="badge bg-success">In Stock ({{ $product->stock_quantity }} left)</span>
                @else
                    <span class="badge bg-danger">Out of Stock</span>
                @endif
            </div>
            
            @if($product->stock_quantity > 0)
            <form action="{{ route('shop.add-to-cart', $product) }}" method="POST" class="mb-3">
                @csrf
                <div class="row g-3 align-items-center">
                    <div class="col-auto">
                        <label for="quantity" class="col-form-label">Quantity:</label>
                    </div>
                    <div class="col-auto">
                        <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="{{ $product->stock_quantity }}" style="width: 80px;">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-gradient btn-lg">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </button>
                    </div>
                </div>
            </form>
            @else
                <button class="btn btn-secondary btn-lg" disabled>
                    <i class="fas fa-shopping-cart me-2"></i>Out of Stock
                </button>
            @endif
            
            <div class="mt-4 pt-3 border-top">
                <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                </a>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="fw-bold mb-4">Related Products</h3>
            <hr>
        </div>
        @foreach($relatedProducts as $related)
        <div class="col-md-3 mb-4">
            <div class="card card-hover h-100">
                @if($related->image)
                    <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top product-image" alt="{{ $related->name }}">
                @else
                    <div class="product-image bg-secondary d-flex align-items-center justify-content-center">
                        <i class="fas fa-image fa-3x text-white"></i>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $related->name }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($related->description, 80) }}</p>
                    <div class="d-flex align-items-center">
                        <span class="price">₱{{ number_format($related->price, 2) }}</span>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <form action="{{ route('shop.add-to-cart', $related) }}" method="POST">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="btn btn-gradient w-100">
                            <i class="fas fa-shopping-cart me-2"></i>Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
@endsection