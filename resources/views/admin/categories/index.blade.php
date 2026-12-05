@extends('layouts.app')
@section('content')
<h2 class="mb-3">Manage Category</h2>

<div class="row g-3">
    {{-- Create --}}
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">Create Category</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.categories.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control">
                    </div>
                    <button type="submit" class="btn btn-brand w-100">Save</button>
                </form>
            </div>
        </div>
    </div>

    {{-- List --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Category List</div>
            <div class="card-body">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Update</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($categories as $c)
                        <tr>
                            <td>CA{{ str_pad($c->id, 3, '0', STR_PAD_LEFT) }}</td>
                            <td>{{ $c->name }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="d-flex gap-2">
                                    @csrf
                                    @method('PUT')
                                    <input type="text" name="name" class="form-control form-control-sm" value="{{ $c->name }}">
                                    <button type="submit" class="btn btn-sm btn-brand">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
