@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
    <div class="page-header">
        <h2><i class="fas fa-credit-card me-2"></i>Checkout</h2>
        <p class="text-muted mb-0">Complete your order</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('orders.place') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-map-marker-alt me-2"></i>Delivery Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Delivery Address *</label>
                            <textarea name="delivery_address" class="form-control" rows="3" required placeholder="Enter complete delivery address">{{ old('delivery_address') }}</textarea>
                            @error('delivery_address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Contact Number *</label>
                            <input type="text" name="contact_number" class="form-control" value="{{ old('contact_number') }}" required placeholder="e.g., 09123456789">
                            @error('contact_number')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-wallet me-2"></i>Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <div class="payment-methods">
                            <div class="form-check payment-option mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="gcash" value="gcash" required>
                                <label class="form-check-label w-100" for="gcash">
                                    <div class="d-flex align-items-center">
                                        <div class="payment-icon bg-primary text-white rounded p-3 me-3">
                                            <i class="fas fa-mobile-alt fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">GCash</h6>
                                            <small class="text-muted">Pay with GCash</small>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check payment-option mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="paymaya" value="paymaya" required>
                                <label class="form-check-label w-100" for="paymaya">
                                    <div class="d-flex align-items-center">
                                        <div class="payment-icon bg-success text-white rounded p-3 me-3">
                                            <i class="fas fa-credit-card fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">PayMaya</h6>
                                            <small class="text-muted">Pay with PayMaya</small>
                                        </div>
                                    </div>
                                </label>
                            </div>

                            <div class="form-check payment-option">
                                <input class="form-check-input" type="radio" name="payment_method" id="cod" value="cod" required>
                                <label class="form-check-label w-100" for="cod">
                                    <div class="d-flex align-items-center">
                                        <div class="payment-icon bg-warning text-white rounded p-3 me-3">
                                            <i class="fas fa-money-bill-wave fa-2x"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">Cash on Delivery</h6>
                                            <small class="text-muted">Pay when you receive</small>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('payment_method')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-shopping-bag me-2"></i>Order Summary</h5>
                    </div>
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <p class="mb-0">{{ $item->product->name }}</p>
                                    <small class="text-muted">{{ $item->quantity }} x ₱{{ number_format($item->product->price, 2) }}</small>
                                </div>
                                <strong>₱{{ number_format($item->subtotal, 2) }}</strong>
                            </div>
                        @endforeach
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal</span>
                            <strong>₱{{ number_format($total, 2) }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Shipping Fee</span>
                            <strong class="text-success">FREE</strong>
                        </div>
                        
                        <hr>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <h5>Total</h5>
                            <h5 class="text-primary">₱{{ number_format($total, 2) }}</h5>
                        </div>
                        
                        <button type="submit" class="btn btn-success w-100 btn-lg">
                            <i class="fas fa-check-circle me-2"></i>Place Order
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('styles')
<style>
    .payment-option {
        border: 2px solid #e9ecef;
        border-radius: 10px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .payment-option:hover {
        border-color: #667eea;
        background: #f8f9fa;
    }
    .payment-option .form-check-input:checked ~ .form-check-label {
        color: #667eea;
    }
    .payment-option .form-check-input:checked ~ .form-check-label .payment-icon {
        transform: scale(1.1);
    }
</style>
@endsection