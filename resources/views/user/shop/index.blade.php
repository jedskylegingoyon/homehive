@extends('layouts.app')

@section('title', 'Shop - HomeHive')

@section('content')
<!-- Hero Section with Black Theme -->
<section class="hero-section" style="background: linear-gradient(135deg, #1a1a1a 0%, #000000 100%); padding: 80px 0; margin-bottom: 60px;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center" data-aos="fade-up">
                <h1 class="display-4 fw-bold mb-4 text-white">Discover Amazing <br>Products at Unbeatable Prices</h1>
                <p class="lead mb-4 text-white-50">Showcase my products at their absolute best. A modern, expressive Products.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="#products" class="btn btn-light btn-lg px-4">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- All Products -->
<section id="products" class="container mb-5">
    <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold">All Products</h2>
        <div class="divider mx-auto" style="width: 60px; height: 3px; background: #000000; margin: 15px auto;"></div>
        <p class="text-muted">Browse our complete collection</p>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mb-4" data-aos="fade-up">
        <form method="GET" action="{{ route('shop.index') }}" class="d-flex gap-2">
            <div class="position-relative">
                <i class="fas fa-search position-absolute" style="left: 12px; top: 50%; transform: translateY(-50%); color: var(--gray);"></i>
                <input type="text" name="search" class="form-control ps-5" placeholder="Search products..." value="{{ request('search') }}" style="width: 250px; border-radius: 12px;">
            </div>
            <select name="sort" class="form-select" onchange="this.form.submit()" style="width: auto; border-radius: 12px;">
                <option value="">Sort by</option>
                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
            <button type="submit" class="btn btn-primary-custom">Search</button>
        </form>
    </div>
    
    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
            <div class="product-card h-100">
                @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" class="product-image" alt="{{ $product->name }}">
                @else
                <div class="product-image bg-light d-flex align-items-center justify-content-center">
                    <i class="fas fa-image fa-3x text-muted"></i>
                </div>
                @endif
                <div class="p-3">
                    <h5 class="fw-bold">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 80) }}</p>
                    <div class="d-flex justify-content-between align-items-center mt-2">
                        <span class="price">₱{{ number_format($product->price, 2) }}</span>
                        <form action="{{ route('shop.add-to-cart', $product) }}" method="POST">
                            @csrf
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="btn btn-primary-custom btn-sm">
                                <i class="fas fa-shopping-cart me-1"></i> Add
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-box-open fa-4x text-muted mb-3 d-block"></i>
            <h3>No products found</h3>
            <p class="text-muted">Check back later for new arrivals</p>
        </div>
        @endforelse
    </div>
    
    <div class="mt-5">
        {{ $products->links() }}
    </div>
</section>

<!-- Features Section -->
<section class="container mb-5">
    <div class="row text-center g-4">
        <div class="col-md-3" data-aos="fade-up">
            <div class="p-4 rounded-4 bg-white shadow-sm">
                <i class="fas fa-truck fa-3x mb-3" style="color: #000000;"></i>
                <h5 class="fw-bold">No Shipping Fee</h5>
                <p class="text-muted small">Enjoy free shipping on all orders</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="p-4 rounded-4 bg-white shadow-sm">
                <i class="fas fa-undo-alt fa-3x mb-3" style="color: #000000;"></i>
                <h5 class="fw-bold">Easy Returns</h5>
                <p class="text-muted small">7-day return policy</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="p-4 rounded-4 bg-white shadow-sm">
                <i class="fas fa-lock fa-3x mb-3" style="color: #000000;"></i>
                <h5 class="fw-bold">Secure Payment</h5>
                <p class="text-muted small">100% secure transactions</p>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="p-4 rounded-4 bg-white shadow-sm">
                <i class="fas fa-headset fa-3x mb-3" style="color: #000000;"></i>
                <h5 class="fw-bold">24/7 Support</h5>
                <p class="text-muted small">Dedicated customer service</p>
            </div>
        </div>
    </div>
</section>  
