@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-5">
    <h1 class="fw-bold mb-4">Shopping Cart</h1>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    @if($cartItems->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Product</th>
                                        <th class="border-0">Price</th>
                                        <th class="border-0">Quantity</th>
                                        <th class="border-0">Subtotal</th>
                                        <th class="border-0">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($cartItems as $item)
                                    <tr>
                                        <td>>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" width="70" height="70" style="object-fit: cover; border-radius: 12px;" class="me-3">
                                                @else
                                                    <div class="bg-light d-flex align-items-center justify-content-center me-3" style="width: 70px; height: 70px; border-radius: 12px;">
                                                        <i class="fas fa-image text-muted"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <h6 class="mb-0 fw-bold">{{ $item->product->name }}</h6>
                                                    <small class="text-muted">{{ Str::limit($item->product->description, 60) }}</small>
                                                </div>
                                            </div>
                                         </div>
                                        <td>₱{{ number_format($item->product->price, 2) }}</td>
                                        <td>
                                            <form action="{{ route('shop.update-cart', $item) }}" method="POST" class="d-flex gap-2">
                                                @csrf
                                                @method('PUT')
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}" style="width: 70px;" class="form-control form-control-sm rounded-3">
                                                <button type="submit" class="btn btn-sm btn-outline-primary rounded-3">Update</button>
                                            </form>
                                        </td>
                                        <td>₱{{ number_format($item->quantity * $item->product->price, 2) }}</td>
                                        <td>
                                            <form action="{{ route('shop.remove-from-cart', $item) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger rounded-3" onclick="return confirm('Remove this item?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                         </td>
                                    </table>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold mb-3">Order Summary</h5>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <span>₱{{ number_format($total, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping</span>
                            <span>Free</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5 mb-3">
                            <span>Total</span>
                            <span class="text-primary">₱{{ number_format($total, 2) }}</span>
                        </div>
                        <a href="{{ route('shop.checkout') }}" class="btn btn-primary-custom w-100 py-3 rounded-3">
                            Proceed to Checkout <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                        <a href="{{ route('shop.index') }}" class="btn btn-outline-custom w-100 mt-3 py-2 rounded-3">
                            <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-5x text-muted mb-4 d-block"></i>
            <h3>Your cart is empty</h3>
            <p class="text-muted mb-4">Looks like you haven't added any items yet</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary-custom btn-lg">
                <i class="fas fa-store me-2"></i>Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection