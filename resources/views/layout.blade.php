<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Distribusi Hasil Panen - @yield('title', 'Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2d5016;
            --secondary-color: #6c9a3d;
            --accent-color: #f39c12;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        .navbar {
            background-color: var(--primary-color);
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.3rem;
        }

        .sidebar {
            background-color: var(--primary-color);
            color: white;
            min-height: calc(100vh - 56px);
            padding-top: 20px;
        }

        .sidebar a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            display: block;
            padding: 10px 20px;
            border-left: 3px solid transparent;
            transition: all 0.3s;
        }

        .sidebar a:hover {
            color: white;
            background-color: rgba(255,255,255,0.1);
            border-left-color: var(--accent-color);
        }

        .sidebar a.active {
            color: white;
            background-color: var(--secondary-color);
            border-left-color: var(--accent-color);
        }

        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-top: 3px solid var(--primary-color);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: bold;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .badge-status-ready {
            background-color: #28a745;
        }

        .badge-status-pending {
            background-color: #ffc107;
        }

        .badge-status-in_transit {
            background-color: #0275d8;
        }

        .badge-status-delivered {
            background-color: #6c757d;
        }

        .badge-status-distributed {
            background-color: #28a745;
        }

        .badge-status-sold {
            background-color: #fd7e14;
        }

        .content-wrapper {
            padding: 20px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .stat-card .number {
            font-size: 2rem;
            color: var(--primary-color);
            font-weight: bold;
        }

        .stat-card .label {
            color: #666;
            font-size: 0.9rem;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(45, 80, 22, 0.05);
        }
    </style>
    @yield('extra_css')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('home') }}">
                🌾 Distribusi Hasil Panen
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item">
                            <span class="nav-link">{{ auth()->user()->name }}</span>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                                @csrf
                                <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                            </form>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('register') }}">Register</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        @auth
            <div class="row">
                <div class="col-md-2 sidebar">
                    <h5 class="px-3 mb-4">Menu</h5>
                    <a href="{{ route('dashboard') }}" class="@if(request()->routeIs('dashboard')) active @endif">
                        📊 Dashboard
                    </a>
                    
                    @if(auth()->user()->isPetani())
                        <a href="{{ route('harvest.index') }}" class="@if(request()->routeIs('harvest.*')) active @endif">
                            🚜 Hasil Panen
                        </a>
                    @endif

                    @if(auth()->user()->isPengepul())
                        <a href="{{ route('distribution.index') }}" class="@if(request()->routeIs('distribution.*')) active @endif">
                            🚚 Distribusi
                        </a>
                        <a href="{{ route('transaction.index') }}" class="@if(request()->routeIs('transaction.*')) active @endif">
                            💰 Transaksi
                        </a>
                    @endif

                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('harvest.index') }}">🚜 Semua Hasil Panen</a>
                        <a href="{{ route('distribution.index') }}">🚚 Semua Distribusi</a>
                        <a href="{{ route('transaction.index') }}">💰 Semua Transaksi</a>
                    @endif
                </div>

                <div class="col-md-10 content-wrapper">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi Kesalahan!</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        @else
            <div class="row">
                <div class="col-12 content-wrapper">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Terjadi Kesalahan!</strong>
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        @endauth
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    @yield('extra_js')
</body>
</html>
