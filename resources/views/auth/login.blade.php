@extends('layouts.app')
@section('title', 'Login - TokAPedia')
@section('max_width', '480px')

@section('content')
    <div class="card p-4 mt-4">
        <h3 class="mb-3">Login</h3>
        <form method="POST" action="{{ url('/login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email or Username</label>
                <input type="text" name="login" class="form-control" value="{{ old('login') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-brand w-100">Login</button>
            <div class="text-center mt-3">
                No account yet? <a href="{{ url('/register') }}">Register</a>
            </div>
        </form>
    </div>
@endsection