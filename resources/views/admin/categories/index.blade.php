@extends('layouts.admin')

@section('title', 'Manage Categories')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">
            <i class="fas fa-tags me-2 text-primary"></i>Categories
        </h2>
        <p class="text-muted mb-0">Manage your product categories</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle me-2"></i>Add New Category
    </a>
</div>



<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Name</th>
                        <th>Slug</th>
                        <th>Products</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th style="width: 120px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $category)
                    <tr>
                        <td class="align-middle">{{ $category->id }}</td>
                        <td class="align-middle">
                            <strong>{{ $category->name }}</strong>
                        </td>
                        <td class="align-middle"><code>{{ $category->slug }}</code></td>
                        <td class="align-middle">
                            <span class="badge bg-primary">
                                {{ $category->products_count ?? 0 }} products
                            </span>
                        </td>
                        <td class="align-middle">
                            @if($category->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td class="align-middle">{{ $category->created_at->format('Y-m-d') }}</td>
                        <td class="align-middle">
                            <a href="{{ route('admin.categories.edit', $category) }}" 
                               class="btn btn-sm btn-outline-primary"
                               title="Edit Category">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" 
                                  method="POST" 
                                  class="d-inline" 
                                  onsubmit="return confirm('Delete this category?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Category">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-tags fa-3x text-muted mb-3 d-block"></i>
                            <p class="text-muted mb-0">No categories found</p>
                            <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-primary mt-3">
                                <i class="fas fa-plus-circle me-1"></i>Add Category
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($categories->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection