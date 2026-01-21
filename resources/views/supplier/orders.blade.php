@extends('layouts.app')

@section('title', 'Order Requests - Supplier')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-clipboard-list me-2"></i>Order Requests</h2>
            <p class="text-muted mb-0">Manage incoming orders from buyers</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="fas fa-boxes me-2"></i>My Products
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($orders->count() > 0)
        <div class="card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order #</th>
                                <th>Product</th>
                                <th>Buyer</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orders as $orderItem)
                                <tr>
                                    <td>
                                        <strong>{{ $orderItem->order->order_number }}</strong>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($orderItem->product->image)
                                                <img src="{{ asset('storage/' . $orderItem->product->image) }}" style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-2">
                                            @endif
                                            <span>{{ $orderItem->product->name }}</span>
                                        </div>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $orderItem->order->user->name }}</strong><br>
                                            <small class="text-muted">{{ $orderItem->order->contact_number }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $orderItem->quantity }}</td>
                                    <td>₱{{ number_format($orderItem->subtotal, 2) }}</td>
                                    <td><span class="badge bg-info">{{ strtoupper($orderItem->order->payment_method) }}</span></td>
                                    <td>
                                        @if($orderItem->order->status == 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($orderItem->order->status == 'approved')
                                            <span class="badge bg-success">Approved</span>
                                        @elseif($orderItem->order->status == 'declined')
                                            <span class="badge bg-danger">Declined</span>
                                        @endif
                                    </td>
                                    <td>{{ $orderItem->created_at->format('M d, Y') }}</td>
                                    <td>
                                        @if($orderItem->order->status == 'pending')
                                            <div class="btn-group" role="group">
                                                <form action="{{ route('supplier.orders.update-status', $orderItem->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="approved">
                                                    <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Approve this order?')">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('supplier.orders.update-status', $orderItem->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="status" value="declined">
                                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Decline this order?')">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <button class="btn btn-secondary btn-sm" disabled>
                                                {{ ucfirst($orderItem->order->status) }}
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4>No Orders Yet</h4>
                <p class="text-muted">You haven't received any orders</p>
            </div>
        </div>
    @endif
@endsection

@section('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
    }
</style>
@endsection