@extends('layouts.admin')

@section('title', 'Manage Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">
            <i class="fas fa-box me-2 text-primary"></i>Products
        </h2>
        <p class="text-muted mb-0">Manage your product catalog</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle me-2"></i>Add New Product
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th style="width: 80px;">Image</th>
                        <th>Name</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr>
                        <td class="align-middle">{{ $product->id }}</td>
                        <td class="align-middle">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" width="50" height="50" style="object-fit: cover; border-radius: 8px;">
                            @else
                                <div class="d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background: #f0f2f5; border-radius: 8px;">
                                    <i class="fas fa-box text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="align-middle">
                            <strong>{{ $product->name }}</strong>
                            <br>
                            <small class="text-muted">{{ Str::limit($product->description, 50) }}</small>
                        </td>
                        <td class="align-middle">
                            <span class="fw-bold text-primary">₱{{ number_format($product->price, 2) }}</span>
                            @if($product->compare_price)
                                <br><small class="text-muted text-decoration-line-through">₱{{ number_format($product->compare_price, 2) }}</small>
                            @endif
                        </td>
                        <td class="align-middle">
                            <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}">
                                {{ $product->stock_quantity }}
                            </span>
                        </td>
                        <td class="align-middle">{{ $product->category->name ?? 'N/A' }}</td>
                        <td class="align-middle">
                            <span class="badge bg-{{ $product->is_active ? 'success' : 'secondary' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">No products found</p>
                            <a href="{{ route('admin.products.create') }}" class="btn btn-sm btn-primary mt-3">Add Your First Product</a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($products->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $products->links() }}
    </div>
    @endif
</div>
@endsection