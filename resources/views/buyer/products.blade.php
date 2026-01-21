@extends('layouts.app')

@section('title', 'Browse Products - Buyer Dashboard')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-shopping-bag me-2"></i>Available Products</h2>
            <p class="text-muted mb-0">Browse and purchase from our suppliers</p>
        </div>
        <div>
            <a href="{{ route('buyer.orders') }}" class="btn btn-info me-2">
                <i class="fas fa-clipboard-list me-2"></i>My Orders
            </a>
            <a href="{{ route('cart.index') }}" class="btn btn-success position-relative">
                <i class="fas fa-shopping-cart me-2"></i>Cart
                @if(Auth::user()->cartItems()->count() > 0)
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                        {{ Auth::user()->cartItems()->count() }}
                    </span>
                @endif
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($products->count() > 0)
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 product-card">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <i class="fas fa-image fa-3x text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title mb-0">{{ $product->name }}</h5>
                                @if($product->stock > 0)
                                    <span class="badge bg-success">Available</span>
                                @else
                                    <span class="badge bg-danger">Out of Stock</span>
                                @endif
                            </div>
                            
                            <p class="card-text text-muted mb-2">{{ Str::limit($product->detail, 100) }}</p>
                            
                            <div class="mb-3">
                                <h4 class="text-primary mb-1">₱{{ number_format($product->price, 2) }}</h4>
                                <small class="text-muted">Stock: {{ $product->stock }} available</small>
                            </div>
                            
                            <div class="supplier-info mb-3 p-2 rounded" style="background: #f8f9fa;">
                                <small class="text-muted">
                                    <i class="fas fa-store me-1"></i>Supplier: <strong>{{ $product->user->name }}</strong>
                                </small>
                            </div>

                            <div class="d-grid gap-2">
                                <a href="{{ route('buyer.show', $product->id) }}" class="btn btn-primary">
                                    <i class="fas fa-eye me-2"></i>View Details
                                </a>
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="fas fa-cart-plus me-2"></i>Add to Cart
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary w-100" disabled>
                                        <i class="fas fa-ban me-2"></i>Out of Stock
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $products->links() }}
        </div>
    @else
        <div class="card text-center py-5">
            <div class="card-body">
                <i class="fas fa-shopping-basket fa-4x text-muted mb-3"></i>
                <h4>No Products Available</h4>
                <p class="text-muted">Check back later for new products</p>
            </div>
        </div>
    @endif
@endsection

@section('styles')
<style>
    .product-card {
        transition: all 0.3s ease;
        border: none;
        border-radius: 15px;
        overflow: hidden;
    }
    .product-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    .supplier-info {
        border-left: 3px solid #667eea;
    }
</style>
@endsection