@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">
            <i class="fas fa-shopping-cart me-2 text-primary"></i>Orders
        </h2>
        <p class="text-muted mb-0">Manage customer orders</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th><i class="fas fa-hashtag me-1"></i>ID</th>
                        <th><i class="fas fa-receipt me-1"></i>Order #</th>
                        <th><i class="fas fa-user me-1"></i>Customer</th>
                        <th><i class="fas fa-dollar-sign me-1"></i>Total</th>
                        <th><i class="fas fa-chart-line me-1"></i>Status</th>
                        <th><i class="fas fa-credit-card me-1"></i>Payment</th>
                        <th><i class="fas fa-calendar me-1"></i>Date</th>
                        <th><i class="fas fa-cog me-1"></i>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td class="align-middle">{{ $order->id }}</td>
                        <td class="align-middle">
                            <strong>{{ $order->order_number }}</strong>
                        </td>
                        <td class="align-middle">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" style="width: 35px; height: 35px;">
                                    {{ substr($order->user->name, 0, 1) }}
                                </div>
                                <div>
                                    <strong>{{ $order->user->name }}</strong>
                                    <br>
                                    <small class="text-muted">{{ $order->user->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="align-middle">
                            <span class="fw-bold text-primary">₱{{ number_format($order->total_amount, 2) }}</span>
                        </td>
                        <td class="align-middle">
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'processing' => 'info',
                                    'shipped' => 'primary',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger'
                                ];
                                $statusIcons = [
                                    'pending' => 'clock',
                                    'processing' => 'sync-alt',
                                    'shipped' => 'truck',
                                    'delivered' => 'check-circle',
                                    'cancelled' => 'times-circle'
                                ];
                                $color = $statusColors[$order->status] ?? 'secondary';
                                $icon = $statusIcons[$order->status] ?? 'shopping-cart';
                            @endphp
                            <span class="badge bg-{{ $color }} px-3 py-2">
                                <i class="fas fa-{{ $icon }} me-1"></i>{{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="align-middle">
                            @php
                                $paymentColors = [
                                    'pending' => 'warning',
                                    'paid' => 'success',
                                    'failed' => 'danger',
                                    'refunded' => 'info'
                                ];
                                $paymentIcons = [
                                    'pending' => 'clock',
                                    'paid' => 'check-circle',
                                    'failed' => 'times-circle',
                                    'refunded' => 'undo-alt'
                                ];
                                $paymentColor = $paymentColors[$order->payment_status] ?? 'secondary';
                                $paymentIcon = $paymentIcons[$order->payment_status] ?? 'credit-card';
                            @endphp
                            <span class="badge bg-{{ $paymentColor }} px-3 py-2">
                                <i class="fas fa-{{ $paymentIcon }} me-1"></i>{{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                        <td class="align-middle">
                            <small>{{ $order->created_at->format('M d, Y') }}</small>
                            <br>
                            <small class="text-muted">{{ $order->created_at->format('h:i A') }}</small>
                        </td>
                        <td class="align-middle">
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-primary" title="View Order">
                                    <i class="fas fa-eye"></i>
                                </a>
                                @if(in_array($order->status, ['cancelled', 'delivered']))
                                    <button type="button" class="btn btn-sm btn-outline-danger" title="Delete Order" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $order->id }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @else
                                    <button type="button" class="btn btn-sm btn-outline-secondary" disabled title="Cannot delete - Order is {{ $order->status }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                            
                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Delete Order</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="text-center">
                                                <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
                                                <h5>Are you sure?</h5>
                                                <p>You are about to delete order <strong>{{ $order->order_number }}</strong></p>
                                                <p class="text-danger">This action cannot be undone!</p>
                                                <hr>
                                                <p class="text-muted small">
                                                    <strong>Order Details:</strong><br>
                                                    Customer: {{ $order->user->name }}<br>
                                                    Total: ₱{{ number_format($order->total_amount, 2) }}<br>
                                                    Status: {{ ucfirst($order->status) }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <form action="{{ route('admin.orders.destroy', $order) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    <i class="fas fa-trash me-2"></i>Yes, Delete Order
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <i class="fas fa-shopping-cart fa-3x text-muted mb-3 d-block"></i>
                                <h5 class="text-muted">No Orders Found</h5>
                                <p class="text-muted mb-0">Orders will appear here once customers place them</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($orders->hasPages())
    <div class="card-footer bg-white border-0 py-3">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection