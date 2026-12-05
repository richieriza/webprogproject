@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Manage Product</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-brand">Create Product</a>
</div>

@if ($products->isEmpty())
    <div class="alert alert-info">No product is found.</div>
@else
<table class="table table-bordered align-middle">
    <thead>
        <tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr>
    </thead>
    <tbody>
    @foreach ($products as $p)
        <tr>
            <td>PR{{ str_pad($p->id, 3, '0', STR_PAD_LEFT) }}</td>
            <td>{{ $p->name }}</td>
            <td>{{ $p->category->name }}</td>
            <td>Rp {{ number_format($p->price, 0, ',', '.') }}</td>
            <td>{{ $p->stock }}</td>
            <td><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-brand">Update</a></td>
        </tr>
    @endforeach
    </tbody>
</table>
@endif
@endsection
