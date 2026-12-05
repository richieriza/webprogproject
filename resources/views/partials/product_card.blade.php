<div class="card h-100">
    <img src="{{ $product->image_url }}" class="card-img-top" alt="{{ $product->name }}"
         style="height: 200px; object-fit: cover;">
    <div class="card-body">
        <h6 class="card-title">{{ $product->name }}</h6>
        <div class="text-secondary small">{{ $product->category->name }}</div>
        <div class="fw-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        <div class="small">Stock: {{ $product->stock }}</div>
    </div>
    <div class="card-footer bg-transparent border-0 pt-0 d-grid gap-2">
        <a href="{{ url('/products/' . $product->id) }}" class="btn btn-detail btn-sm">Detail</a>

        @if(($showCart ?? false) && auth()->check() && auth()->user()->role === 'member')
            <form method="POST" action="{{ route('cart.add') }}" class="d-grid">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="btn btn-brand btn-sm">Add to Cart</button>
            </form>
        @endif
    </div>
</div>
