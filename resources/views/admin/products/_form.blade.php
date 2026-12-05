<div class="mb-3">
    <label class="form-label">Product Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" value="{{ old('price', $product->price ?? '') }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" value="{{ old('stock', $product->stock ?? '') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        <option value="">Select category</option>
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>
                {{ $c->name }}
            </option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">{{ isset($product) ? 'Change Image' : 'Image' }}</label>
    <input type="file" name="image" class="form-control" accept="image/*">
</div>
<button type="submit" class="btn btn-brand w-100">{{ $button }}</button>
