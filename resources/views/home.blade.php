@extends('layouts.app')
@section('title', 'Home - TokAPedia')

@section('content')
    <h2 class="mb-3">Product List</h2>

    @if(session('last_search'))
        <div class="alert alert-info">Last search: {{ session('last_search') }}</div>
    @endif

    <form method="GET" action="{{ url('/search') }}" class="d-flex gap-2 mb-4">
        <input type="text" name="q" class="form-control" placeholder="Search products...">
        <button type="submit" class="btn btn-brand">Search</button>
    </form>

    @if($products->isEmpty())
        <p class="text-center text-secondary">No product is found.</p>
    @else
        <div class="row g-3">
            @foreach($products as $product)
                <div class="col-12 col-sm-6 col-lg-3">
                    @include('partials.product_card', ['product' => $product, 'showCart' => true])
                </div>
            @endforeach
        </div>
    @endif
@endsection
