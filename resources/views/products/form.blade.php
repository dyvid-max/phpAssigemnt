<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="product_id" class="form-label">Product ID *</label>
            <input type="text" class="form-control" id="product_id" name="product_id" 
                   value="{{ old('product_id', $product->product_id ?? '') }}" required>
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="name" class="form-label">Product Name *</label>
            <input type="text" class="form-control" id="name" name="name" 
                   value="{{ old('name', $product->name ?? '') }}" required>
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="mb-3">
            <label for="price" class="form-label">Price *</label>
            <input type="number" step="0.01" class="form-control" id="price" name="price" 
                   value="{{ old('price', $product->price ?? '') }}" required min="0">
        </div>
    </div>
    <div class="col-md-4">
        <div class="mb-3">
            <label for="stock_quantity" class="form-label">Stock Quantity *</label>
            <input type="number" class="form-control" id="stock_quantity" name="stock_quantity" 
                   value="{{ old('stock_quantity', $product->stock_quantity ?? '') }}" required min="0">
        </div>
    </div>
    <div class="col-md-4">
         <div class="mb-3">
            <label for="category" class="form-label">Category *</label>
            <select class="form-select" id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="Accessory" {{ (old('category', $product->category ?? '') == 'Accessory') ? 'selected' : '' }}>Accessory</option>
                <option value="Beverages" {{ (old('category', $product->category ?? '') == 'Beverages') ? 'selected' : '' }}>Beverages</option>
                <option value="snacks" {{ (old('category', $product->category ?? '') == 'snacks') ? 'selected' : '' }}>Snacks</option>
                <option value="Toys" {{ (old('category', $product->category ?? '') == 'Toys') ? 'selected' : '' }}>Toys</option>
                <option value="Sports" {{ (old('category', $product->category ?? '') == 'Sports') ? 'selected' : '' }}>Sports</option>
            </select>
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="status" class="form-label">Status *</label>
    <select class="form-select" id="status" name="status" required>
        <option value="">Select Status</option>
        <option value="In Stock" {{ (old('status', $product->status ?? '') == 'In Stock') ? 'selected' : '' }}>In Stock</option>
        <option value="Out of Stock" {{ (old('status', $product->status ?? '') == 'Out of Stock') ? 'selected' : '' }}>Out of Stock</option>
        <option value="Discontinued" {{ (old('status', $product->status ?? '') == 'Discontinued') ? 'selected' : '' }}>Discontinued</option>
    </select>
</div>