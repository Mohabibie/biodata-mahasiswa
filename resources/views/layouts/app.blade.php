<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biodata Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f1f4f9; }
        .navbar { background: linear-gradient(90deg, #4f46e5, #7c3aed); }
        .card { border: 0; border-radius: 14px; box-shadow: 0 4px 14px rgba(0,0,0,.08); }
        .menu-card { transition: transform .2s; }
        .menu-card:hover { transform: translateY(-6px); }
        .menu-icon { font-size: 3rem; }
        .table { border-radius: 12px; overflow: hidden; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-mortarboard-fill me-2"></i>Biodata Mahasiswa
            </a>
            <div>
                <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-light me-1">Dashboard</a>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-light">Data Mahasiswa</a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if (session('success'))
            <div class="alert alert-success shadow-sm">
                <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
            </div>
        @endif
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>