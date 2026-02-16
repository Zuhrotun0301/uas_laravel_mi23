<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel UAS')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --bg-light: #fcfcfd;
            --primary-soft: #a3d5ff;
            --secondary-soft: #ffd3a3;
            --accent-soft: #c3a3ff;
            --text-dark: #333;
            --gradient1: linear-gradient(135deg, #e0f7fa 0%, #ffecb3 100%);
            --gradient2: linear-gradient(135deg, #f3e5f5 0%, #e1f5fe 100%);
        }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--gradient1);
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar { background: var(--primary-soft); box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .navbar .nav-link { color: #212529; transition: color .2s; }
        .navbar .nav-link:hover { color: #000; }
        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            transition: transform .2s;
        }
        .card:hover { transform: translateY(-4px); }
        .card .card-title { color: var(--accent-soft); }
        .btn-primary {
            background-color: var(--secondary-soft);
            border-color: var(--secondary-soft);
            color: #212529;
            transition: background-color .2s;
        }
        .btn-primary:hover {
            background-color: #ffd0a0;
            border-color: #ffd0a0;
        }
        .table thead { background-color: var(--accent-soft); color: #212529; }
        .table tbody tr:hover { background-color: #f4f6f8; }
        h1, h2 { font-weight: 600; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}">UAS Laravel</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('pages.about') }}">Tentang</a></li>
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('categories.index') }}">Kategori</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>