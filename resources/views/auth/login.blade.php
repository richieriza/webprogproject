@extends('layouts.app')

@section('title', 'Login - TokAPedia')

@section('max_width', '700px')

@section('content')
    <div class="card p-3 mt-4">
        <h2 class="mb-2 text-center">Login</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label">Email or Username</label>
                <input type="text" name="login" class="form-control" value="{{ old('login') }}">
            </div>
            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button type="submit" class="btn btn-brand w-100">Login</button>
            <div class="text-center mt-3">
                No account yet? <a href="{{ route('register') }}">Register</a>
            </div>
        </form>
    </div>
@endsection