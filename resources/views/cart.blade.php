@extends('layouts.app')
@section('title', 'Cart - TokAPedia')

@section('content')
    <h3 class="mb-3">Cart Page</h3>

    @if($cartItems->isEmpty())
        <div class="card p-4 text-center">
            <p class="mb-3">Your cart is empty.</p>
            <a href="{{ url('/') }}" class="btn btn-brand">Continue Shopping</a>
        </div>
    @else
        <div class="card p-2">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th style="width:200px">Quantity</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $cart)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $cart->product->image_url }}" width="50" height="50" style="object-fit:cover" class="rounded me-2">
                                        {{ $cart->product->name }}
                                    </div>
                                </td>
                                <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $cart) }}" class="d-flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->product->stock }}" class="form-control form-control-sm">
                                        <button class="btn btn-detail btn-sm">Update</button>
                                    </form>
                                </td>
                                <td>Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.destroy', $cart) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <h5 class="mb-0">Total: Rp {{ number_format($totalPrice, 0, ',', '.') }}</h5>
                <a href="{{ route('checkout') }}" class="btn btn-brand">Checkout</a>
            </div>
        </div>
    @endif
@endsection