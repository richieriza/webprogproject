@extends('layouts.app')
@section('title', $product->name . ' - TokAPedia')

@section('content')
    <div class="row g-4 align-items-center mt-4">
        <div class="col-md-5">
            <div class="bg-white rounded p-3 text-center">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}"
                    class="img-fluid" style="max-height: 420px; object-fit: contain;">
            </div>
        </div>

        <div class="col-md-7">
            <h2>{{ $product->name }}</h2>
            <div class="text-secondary mb-2">Category: {{ $product->category->name }}</div>
            <h4 class="mb-2" style="color: var(--detail);">Rp {{ number_format($product->price, 0, ',', '.') }}</h4>
            <div class="mb-3">Available stock: {{ $product->stock }}</div>
            <p>{{ $product->description }}</p>

            @guest
                <a href="{{ url('/login') }}" class="btn btn-brand">Login to Buy</a>
            @else
                @if(auth()->user()->role === 'member')
                    <form method="POST" action="{{ route('cart.add') }}" class="d-flex gap-2">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="number" name="quantity"
                               class="form-control w-25 @error('quantity') is-invalid @enderror"
                               value="{{ old('quantity', 1) }}" min="1" max="{{ $product->stock }}">
                        <button type="submit" class="btn btn-brand flex-grow-1">Add to Cart</button>
                    </form>
                @endif
            @endguest
        </div>
    </div>
@endsection
