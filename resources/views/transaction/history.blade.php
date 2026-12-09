@extends('layouts.app')
@section('title', 'History - TokAPedia')

@section('content')
    <h3 class="mb-3">Transaction History</h3>

    @if($transactions->isEmpty())
        <div class="card p-4 text-center">
            <p class="mb-3">No transaction found.</p>
            <a href="{{ url('/') }}" class="btn btn-brand">Start Shopping</a>
        </div>
    @else
        <div class="card p-3">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Total</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $t)
                            <tr>
                                <td>{{ sprintf('TR%03d', $t->id) }}</td>
                                <td>{{ $t->created_at->format('Y-m-d') }}</td>
                                <td>Rp {{ number_format($t->total_price, 0, ',', '.') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('transactions.show', $t) }}" class="btn btn-detail btn-sm">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection