@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-clipboard-list me-2"></i>My Orders</h2>
            <p class="text-muted mb-0">Track and manage your orders</p>
        </div>
        <a href="{{ route('buyer.products') }}" class="btn btn-primary">
            <i class="fas fa-shopping-bag me-2"></i>Continue Shopping
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">Order #{{ $order->order_number }}</h5>
                        <small class="text-muted">Placed on {{ $order->created_at->format('M d, Y h:i A') }}</small>
                    </div>
                    <div>
                        @if($order->status == 'pending')
                            <span class="badge bg-warning">Pending Approval</span>
                        @elseif($order->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($order->status == 'declined')
                            <span class="badge bg-danger">Declined</span>
                        @elseif($order->status == 'delivered')
                            <span class="badge bg-info">Delivered</span>
                        @endif
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="mb-2">Order Items:</h6>
                            @foreach($order->orderItems as $item)
                                <div class="d-flex align-items-center mb-2">
                                    @if($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" style="width: 50px; height: 50px; object-fit: cover;" class="rounded me-3">
                                    @endif
                                    <div>
                                        <p class="mb-0">{{ $item->product->name }}</p>
                                        <small class="text-muted">{{ $item->quantity }} x ₱{{ number_format($item->price, 2) }} = ₱{{ number_format($item->subtotal, 2) }}</small>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="col-md-4">
                            <div class="bg-light p-3 rounded">
                                <p class="mb-2"><strong>Total:</strong> ₱{{ number_format($order->total_amount, 2) }}</p>
                                <p class="mb-2"><strong>Payment:</strong> {{ strtoupper($order->payment_method) }}</p>
                                @if($order->delivery_date)
                                    <p class="mb-0"><strong>Est. Delivery:</strong> {{ $order->delivery_date->format('M d, Y') }}</p>
                                @endif
                            </div>
                            <a href="{{ route('buyer.order.details', $order->id) }}" class="btn btn-primary w-100 mt-3">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <div class="d-flex justify-content-center mt-4">
            {{ $orders->links() }}
        </div>
    @else
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                <h4>No Orders Yet</h4>
                <p class="text-muted">You haven't placed any orders</p>
                <a href="{{ route('buyer.products') }}" class="btn btn-primary">
                    <i class="fas fa-shopping-bag me-2"></i>Start Shopping
                </a>
            </div>
        </div>
    @endif
@endsection