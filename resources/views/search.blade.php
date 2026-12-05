@extends('layouts.app')
@section('title', 'Search Product - TokAPedia')

@section('content')
    <h2 class="mb-3">Search Product</h2>

    <form method="GET" action="{{ url('/search') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" class="form-control" value="{{ request('q') }}" placeholder="Search products...">
        <button type="submit" class="btn btn-brand">Search</button>
    </form>

    @if(!is_null($products))
        <p class="small text-secondary">Results for: <strong>{{ request('q') }}</strong></p>

        @if($products->isEmpty())
            <p class="text-center text-secondary">No product is found.</p>
        @else
            <div class="row g-3">
                @foreach($products as $product)
                    <div class="col-12 col-sm-6 col-lg-3">
                        @include('partials.product_card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection
