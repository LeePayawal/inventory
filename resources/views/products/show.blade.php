@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-box me-2"></i>Product Details</h2>
            <p class="text-muted mb-0">View product information</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Products
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-12 mb-4">
                    <div class="bg-light p-4 rounded">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-tag me-2"></i>PRODUCT NAME
                        </label>
                        <h3 class="mb-0">{{ $product->name }}</h3>
                    </div>
                </div>

                <div class="col-md-12 mb-4">
                    <div class="bg-light p-4 rounded">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-align-left me-2"></i>DESCRIPTION
                        </label>
                        <p class="mb-0" style="white-space: pre-line;">{{ $product->detail }}</p>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="bg-light p-3 rounded">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-plus me-2"></i>CREATED
                        </label>
                        <p class="mb-0">{{ $product->created_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <div class="bg-light p-3 rounded">
                        <label class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-calendar-check me-2"></i>LAST UPDATED
                        </label>
                        <p class="mb-0">{{ $product->updated_at->format('M d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="col-md-12 text-center mt-3">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-lg px-5">
                        <i class="fas fa-edit me-2"></i>Edit Product
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-lg px-5 ms-2">
                            <i class="fas fa-trash me-2"></i>Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection