@extends('layouts.app')
@section('content')
<h2 class="mb-3">Update Product</h2>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.products._form', ['button' => 'Update Product'])
    </form>
</div></div>
@endsection
