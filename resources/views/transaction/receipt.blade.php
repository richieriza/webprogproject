@extends('layouts.app')
@section('title', 'Receipt - TokAPedia')

@section('content')
    <h3 class="mb-3">Transaction Receipt</h3>

    <div class="card p-3 mb-3">
        <div>
            <strong>Transaction ID:</strong> {{ sprintf('TR%03d', $transaction->id) }}
        </div>
        <div>
            <strong>Date:</strong> {{ $transaction->created_at->format('Y-m-d') }}
        </div>
        <div>
            <strong>Shipping Address:</strong> {{ $transaction->shipping_address }}
        </div>
    </div>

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
                    @foreach($transaction->details as $detail)
                        <tr>
                            <td>{{ $detail->product->name }}</td>
                            <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>Rp {{ number_format($detail->price * $detail->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <h5 class="text-end mt-3 mb-0">Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</h5>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('history') }}" class="btn btn-detail">View History</a>
        <a href="{{ url('/') }}" class="btn btn-brand">Back to Home</a>
    </div>
@endsection