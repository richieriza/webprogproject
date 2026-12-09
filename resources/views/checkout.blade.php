@extends('layouts.app')
@section('title', 'Checkout - TokAPedia')

@section('content')
    <h3 class="mb-3">Checkout Page</h3>

    <div class="card p-3 mb-3">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $cart)
                        <tr>
                            <td>{{ $cart->product->name }}</td>
                            <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                            <td>{{ $cart->quantity }}</td>
                            <td>Rp {{ number_format($cart->product->price * $cart->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <h5 class="text-end mt-3 mb-0">Total: Rp {{ number_format($totalPrice, 0, ',', '.') }}</h5>
    </div>

    <form method="POST" action="{{ route('checkout.process') }}" class="card p-3">
        @csrf
        <div class="mb-3">
            <label class="form-label">Shipping Address</label>
            <textarea name="shipping_address" rows="3" class="form-control">{{ old('shipping_address', auth()->user()->address) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('cart.index') }}" class="btn btn-outline-warning">Back to Cart</a>
            <button type="submit" class="btn btn-brand flex-grow-1">Process Checkout</button>
        </div>
    </form>
@endsection