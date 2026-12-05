<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'TokAPedia')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --brand: #3a5a40;
            --brand-dark: #2f4a34;
            --detail: #D8B965;
            --detail-dark: #c4a759;
        }
        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            background-image:
                linear-gradient(rgba(33, 37, 41, 0.20), rgba(33, 37, 41, 0.88)),
                url('{{ asset('images/background/background.png') }}');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
        }
        .navbar { background: var(--brand); }
        .navbar .navbar-brand { font-weight: 700; color: #fff; }
        .navbar .nav-link, .navbar .btn-link {
            color: rgba(255, 255, 255, .75); text-decoration: none; padding: .5rem;
        }
        .navbar .nav-link:hover, .navbar .nav-link.active { color: #fff; }

        .btn-brand { background: var(--brand); border-color: var(--brand); color: #fff; }
        .btn-brand:hover { background: var(--brand-dark); border-color: var(--brand-dark); color: #fff; }
        .btn-detail { background: var(--detail); border-color: var(--detail); color: #212529; }
        .btn-detail:hover { background: var(--detail-dark); border-color: var(--detail-dark); color: #212529; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container" style="max-width: 960px;">
        <a class="navbar-brand" href="{{ url('/') }}">TokAPedia</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('search') ? 'active' : '' }}" href="{{ url('/search') }}">Search</a></li>

                @auth
                    @if(auth()->user()->role === 'member')
                        <li class="nav-item"><a class="nav-link {{ request()->is('cart*') ? 'active' : '' }}" href="{{ url('/cart') }}">Cart</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('history*') ? 'active' : '' }}" href="{{ url('/history') }}">History</a></li>
                    @elseif(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/products*') ? 'active' : '' }}" href="{{ url('/admin/products') }}">Manage Product</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('admin/categories*') ? 'active' : '' }}" href="{{ url('/admin/categories') }}">Manage Category</a></li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav">
                @guest
                    <li class="nav-item"><a class="nav-link {{ request()->is('login') ? 'active' : '' }}" href="{{ url('/login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->is('register') ? 'active' : '' }}" href="{{ url('/register') }}">Register</a></li>
                @else
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="{{ url('/profile') }}">{{ auth()->user()->username }}</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Logout</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4" style="max-width: @yield('max_width', '960px');">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
