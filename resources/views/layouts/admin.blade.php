<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard - AutoDrive')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body { background-color: #f4f6f9; }
        .wrapper { display: flex; min-height: 100vh; }
        .sidebar { min-width: 250px; background-color: #212529; color: #fff; transition: all 0.3s; }
        .sidebar-header { padding: 20px; background-color: #1a1d20; text-align: center; }
        .nav-link { color: rgba(255,255,255,.75); padding: 12px 20px; margin: 5px 15px; border-radius: 8px; transition: 0.2s; }
        .nav-link:hover, .nav-link.active { background-color: #0d6efd; color: #fff; }
        .content { width: 100%; display: flex; flex-direction: column; }
        .topbar { background-color: #fff; height: 60px; padding: 0 20px; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 4px rgba(0,0,0,.04); }
        .main-content { padding: 20px; flex-grow: 1; }
    </style>
</head>
<body>

<div class="wrapper">
    <nav class="sidebar">
        <div class="sidebar-header">
            <h4 class="fw-bold mb-0 text-white"><i class="bi bi-car-front-fill text-primary me-2"></i>AutoDrive</h4>
        </div>
        <div class="mt-4">
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a href="{{ route('cars.index') }}" class="nav-link {{ request()->routeIs('cars.*') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/') }}" target="_blank" class="nav-link">
                        <i class="bi bi-globe me-2"></i> Lihat Landing Page
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="content">
        <header class="topbar">
            <h5 class="mb-0 fw-bold text-secondary">@yield('header_title', 'Dashboard')</h5>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted"><i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name ?? 'Administrator' }}</span>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                </form>
            </div>
        </header>

        <main class="main-content">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>