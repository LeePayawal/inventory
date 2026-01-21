@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-receipt me-2"></i>Order Details</h2>
            <p class="text-muted mb-0">Order #{{ $order->order_number }}</p>
        </div>
        <a href="{{ route('buyer.orders') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Orders
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-box me-2"></i>Order Items</h5>
                </div>
                <div class="card-body">
                    @foreach($order->orderItems as $item)
                        <div class="row align-items-center mb-3 pb-3 border-bottom">
                            <div class="col-md-2">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="img-fluid rounded" alt="{{ $item->product->name }}">
                                @else
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 80px;">
                                        <i class="fas fa-image fa-2x text-muted"></i>
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-5">
                                <h6 class="mb-1">{{ $item->product->name }}</h6>
                                <small class="text-muted">Supplier: {{ $item->supplier->name }}</small>
                            </div>
                            <div class="col-md-2 text-center">
                                <p class="mb-0">Qty: {{ $item->quantity }}</p>
                            </div>
                            <div class="col-md-3 text-end">
                                <p class="mb-0 text-muted">₱{{ number_format($item->price, 2) }} each</p>
                                <h6 class="mb-0 text-primary">₱{{ number_format($item->subtotal, 2) }}</h6>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Delivery Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold text-muted small">DELIVERY ADDRESS</label>
                            <p>{{ $order->delivery_address }}</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-bold text-muted small">CONTACT NUMBER</label>
                            <p>{{ $order->contact_number }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Order Status</h5>
                </div>
                <div class="card-body text-center">
                    @if($order->status == 'pending')
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h4 class="text-warning">Pending Approval</h4>
                        <p class="text-muted">Waiting for supplier confirmation</p>
                    @elseif($order->status == 'approved')
                        <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                        <h4 class="text-success">Approved</h4>
                        <p class="text-muted">Your order has been approved</p>
                        @if($order->delivery_date)
                            <div class="alert alert-info">
                                <strong>Expected Delivery:</strong><br>
                                {{ $order->delivery_date->format('F d, Y') }}
                            </div>
                        @endif
                    @elseif($order->status == 'declined')
                        <i class="fas fa-times-circle fa-3x text-danger mb-3"></i>
                        <h4 class="text-danger">Declined</h4>
                        <p class="text-muted">Your order was declined by the supplier</p>
                    @elseif($order->status == 'delivered')
                        <i class="fas fa-box-open fa-3x text-info mb-3"></i>
                        <h4 class="text-info">Delivered</h4>
                        <p class="text-muted">Order completed</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-receipt me-2"></i>Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Order Date:</span>
                        <strong>{{ $order->created_at->format('M d, Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Payment Method:</span>
                        <strong>{{ strtoupper($order->payment_method) }}</strong>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <h5>Total Amount:</h5>
                        <h5 class="text-primary">₱{{ number_format($order->total_amount, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection