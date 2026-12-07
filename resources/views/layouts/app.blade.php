
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'OS Attendance')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background-color: #f5f7fb;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background-color: #172554;
        }

        .sidebar .brand {
            color: white;
            font-size: 20px;
            font-weight: bold;
        }

        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #2563eb;
            color: white;
        }

        .main-content {
            min-width: 0;
            flex: 1;
        }

        .content-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.04);
        }

        @media (max-width: 767px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }

            .sidebar .nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 5px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="d-flex flex-column flex-md-row">

    <aside class="sidebar p-3">
        <div class="brand mb-4">
            <i class="bi bi-calendar-check"></i>
            OS Attendance
        </div>

        <div class="text-uppercase text-secondary small mb-2">
            Menu Utama
        </div>

        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}"
               class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid me-2"></i> Dashboard
            </a>

            <a href="{{ route('karyawan.index') }}"
               class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Data Karyawan
            </a>

            <a href="{{ route('absensi.masuk') }}"
               class="nav-link {{ request()->routeIs('absensi.masuk') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-in-right me-2"></i> Absen Masuk
            </a>

            <a href="{{ route('absensi.pulang') }}"
               class="nav-link {{ request()->routeIs('absensi.pulang') ? 'active' : '' }}">
                <i class="bi bi-box-arrow-right me-2"></i> Absen Pulang
            </a>

            <a href="{{ route('rekap.index') }}"
               class="nav-link {{ request()->routeIs('rekap.*') ? 'active' : '' }}">
                <i class="bi bi-clock-history me-2"></i> Riwayat & Rekap
            </a>
        </nav>
    </aside>

    <main class="main-content">
        <header class="bg-white border-bottom px-4 py-3">
            <h5 class="mb-0">@yield('page-title', 'Dashboard')</h5>
            <small class="text-secondary">
                Sistem Absensi Karyawan Outsourcing
            </small>
        </header>

        <div class="p-3 p-md-4">
            @yield('content')
        </div>
    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
