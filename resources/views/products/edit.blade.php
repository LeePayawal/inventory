@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="page-header d-flex justify-content-between align-items-center">
        <div>
            <h2><i class="fas fa-edit me-2"></i>Edit Product</h2>
            <p class="text-muted mb-0">Update product information</p>
        </div>
        <a href="{{ route('products.index') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left me-2"></i>Back to Products
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong><i class="fas fa-exclamation-triangle me-2"></i>Whoops!</strong> There were some problems with your input.
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-tag me-2"></i>Product Name
                        </label>
                        <input type="text" name="name" class="form-control form-control-lg" value="{{ $product->name }}" required>
                    </div>

                    <div class="col-md-3 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-dollar-sign me-2"></i>Price
                        </label>
                        <input type="number" name="price" step="0.01" min="0" class="form-control form-control-lg" value="{{ $product->price }}" required>
                    </div>

                    <div class="col-md-3 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-boxes me-2"></i>Stock Quantity
                        </label>
                        <input type="number" name="stock" min="0" class="form-control form-control-lg" value="{{ $product->stock }}" required>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-image me-2"></i>Product Image
                        </label>
                        @if($product->image)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" style="max-height: 200px;" class="img-thumbnail">
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*" id="imageInput">
                        <small class="text-muted">Leave empty to keep current image</small>
                        <div class="mt-2">
                            <img id="imagePreview" src="" alt="" style="max-height: 200px; display: none;" class="img-thumbnail">
                        </div>
                    </div>

                    <div class="col-md-12 mb-4">
                        <label class="form-label fw-semibold">
                            <i class="fas fa-align-left me-2"></i>Product Description
                        </label>
                        <textarea name="detail" class="form-control" rows="6" required>{{ $product->detail }}</textarea>
                    </div>

                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="fas fa-save me-2"></i>Update Product
                        </button>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg px-5 ms-2">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('imagePreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection

@section('styles')
<style>
    .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    }
    .form-control-lg {
        padding: 12px 20px;
        border-radius: 10px;
    }
    textarea.form-control {
        border-radius: 10px;
    }
</style>
@endsection