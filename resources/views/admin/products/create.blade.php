@extends('layouts.app')
@section('content')
<h2 class="mb-3">Create Product</h2>
<div class="card"><div class="card-body">
    <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.products._form', ['button' => 'Save Product'])
    </form>
</div></div>
@endsection
