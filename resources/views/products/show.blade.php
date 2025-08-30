@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Product Details</h4>
                <div class="btn-group">
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" 
                          onsubmit="return confirmDelete()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Basic Information</h5>
                        <p><strong>Product ID:</strong> {{ $product->product_id }}</p>
                        <p><strong>Name:</strong> {{ $product->name }}</p>
                        <p><strong>Category:</strong> {{ $product->category }}</p>
                        <p><strong>Status:</strong> 
                            <span class="badge 
                                @if($product->status == 'In Stock') bg-success
                                @elseif($product->status == 'Out of Stock') bg-warning
                                @else bg-danger @endif">
                                {{ $product->status }}
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Pricing & Inventory</h5>
                        <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
                        <p><strong>Stock Quantity:</strong> {{ $product->stock_quantity }}</p>
                        <p><strong>Created:</strong> {{ $product->created_at->format('M d, Y') }}</p>
                        <p><strong>Last Updated:</strong> {{ $product->updated_at->format('M d, Y') }}</p>
                    </div>
                </div>
                
                <hr>
                
                <h5>Description</h5>
                <p>{{ $product->description ?: 'No description provided.' }}</p>
            </div>
            <div class="card-footer">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Products
                </a>
            </div>
        </div>
    </div>
</div>
@endsection