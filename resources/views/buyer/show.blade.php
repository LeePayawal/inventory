@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-box-open me-2"></i>Product Details</h2>
        </div>
        <a href="{{ route('buyer.products') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Products
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-5">
            <div class="card mb-4">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 400px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="fas fa-image fa-5x text-muted"></i>
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card product-detail-card mb-4">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h2 class="mb-0">{{ $product->name }}</h2>
                        @if($product->stock > 0)
                            <span class="badge bg-success fs-6">In Stock</span>
                        @else
                            <span class="badge bg-danger fs-6">Out of Stock</span>
                        @endif
                    </div>

                    <div class="mb-4">
                        <h1 class="text-primary mb-2">₱{{ number_format($product->price, 2) }}</h1>
                        <p class="text-muted mb-0">
                            <i class="fas fa-boxes me-2"></i>Available Stock: <strong>{{ $product->stock }} units</strong>
                        </p>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded">
                        <h6 class="fw-bold mb-2">
                            <i class="fas fa-store me-2 text-primary"></i>Supplier Information
                        </h6>
                        <p class="mb-1"><strong>{{ $product->user->name }}</strong></p>
                        <small class="text-muted">{{ $product->user->email }}</small>
                    </div>

                    <hr>

                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">
                            <i class="fas fa-info-circle me-2 text-primary"></i>Product Description
                        </h5>
                        <p class="text-muted" style="white-space: pre-line; line-height: 1.8;">{{ $product->detail }}</p>
                    </div>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold">Quantity</label>
                                <input type="number" name="quantity" class="form-control form-control-lg" value="1" min="1" max="{{ $product->stock }}" {{ $product->stock == 0 ? 'disabled' : '' }} required>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            @if($product->stock > 0)
                                <button type="submit" class="btn btn-success btn-lg">
                                    <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                </button>
                            @else
                                <button class="btn btn-secondary btn-lg" disabled>
                                    <i class="fas fa-ban me-2"></i>Out of Stock
                                </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <i class="fas fa-shipping-fast fa-2x text-primary mb-2"></i>
                            <p class="mb-0 small"><strong>Fast Delivery</strong></p>
                            <small class="text-muted">Within 7 days</small>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <i class="fas fa-shield-alt fa-2x text-success mb-2"></i>
                            <p class="mb-0 small"><strong>Secure Payment</strong></p>
                            <small class="text-muted">100% Protected</small>
                        </div>
                        <div class="col-md-4">
                            <i class="fas fa-headset fa-2x text-info mb-2"></i>
                            <p class="mb-0 small"><strong>24/7 Support</strong></p>
                            <small class="text-muted">Customer Care</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('styles')
<style>
    .product-detail-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
</style>
@endsection