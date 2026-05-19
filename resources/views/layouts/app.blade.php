<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sekolah') — SIM Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body        { background: #f0f4f8; }
        .sidebar    { min-height: calc(100vh - 56px); background: #fff;
                      border-right: 1px solid #dee2e6; padding: 1rem; }
        .nav-link.active, .nav-link:hover
                    { background: #0d6efd; color: #fff !important;
                      border-radius: 6px; }
        .nav-link   { color: #333; padding: .5rem .75rem;
                      display: block; text-decoration: none; margin-bottom: 2px; }
        .main       { padding: 1.5rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container-fluid">
        <span class="navbar-brand fw-bold">🏫Sekolah Merdeka</span>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">

        <div class="col-md-2 sidebar">
            <p class="text-muted small fw-semibold mt-2 mb-1">MASTER DATA</p>
            <a href="{{ route('jurusans.index') }}"
               class="nav-link {{ request()->routeIs('jurusans.*') ? 'active' : '' }}">
                📚 Jurusan
            </a>
            <a href="{{ route('kelas.index') }}"
               class="nav-link {{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                🏫 Kelas
            </a>
            <a href="{{ route('gurus.index') }}"
               class="nav-link {{ request()->routeIs('gurus.*') ? 'active' : '' }}">
                👨‍🏫 Guru
            </a>

            <p class="text-muted small fw-semibold mt-3 mb-1">DATA SISWA</p>
            <a href="{{ route('siswas.index') }}"
               class="nav-link {{ request()->routeIs('siswas.*') ? 'active' : '' }}">
                👨‍🎓 Siswa
            </a>
            <a href="{{ route('nilai-siswas.index') }}"
               class="nav-link {{ request()->routeIs('nilai-siswas.*') ? 'active' : '' }}">
                📝 Nilai
            </a>
        </div>

        <div class="col-md-10 main">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>