@extends('layouts.app')
@section('title', 'Register - TokAPedia')
@section('max_width', '620px')

@section('content')
    <div class="card p-4 mt-4">
        <h3 class="mb-3">Register</h3>
        <form method="POST" action="{{ url('/register') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" value="{{ old('username') }}">
            </div>
            <div class="mb-4">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
            </div>
            <div class="mb-4">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label">Address</label>
                <textarea name="address" rows="3" class="form-control">{{ old('address') }}</textarea>
            </div>
            <button type="submit" class="btn btn-brand w-100">Register</button>
            <div class="text-center mt-3">
                Already have an account? <a href="{{ url('/login') }}">Login</a>
            </div>
        </form>
    </div>
@endsection