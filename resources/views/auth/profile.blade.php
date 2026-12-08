@extends('layouts.app')
@section('title', 'Profile - TokAPedia')
@section('max_width', '560px')

@section('content')
    <div class="card p-4 mt-4">
        <h3 class="mb-3">Profile Page</h3>

        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Role</label>
                <input type="text" class="form-control" value="{{ ucfirst($user->role) }}" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->full_name) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea name="address" rows="3" class="form-control">{{ old('address', $user->address) }}</textarea>
            </div>

            <button type="submit" class="btn btn-brand w-100">Save Changes</button>
        </form>
    </div>
@endsection