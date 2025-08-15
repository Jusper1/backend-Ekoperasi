<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>

    <!-- Bootstrap CSS lama -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap CSS tambahan -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons (optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
        }
        .sidebar {
            min-height: 100vh;
            background-color: #343a40;
            color: white;
            width: 220px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 4px;
            margin-bottom: 5px;
        }
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #007bff;
        }
        .header {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar p-3">
        <h5 class="text-white">Admin Menu</h5>
<ul class="nav flex-column mt-2">
    <li class="nav-item">
        <a href="/admin/dashboard" class="nav-link">
            Dashboard
        </a>
    </li>
    {{-- menu lainnya --}}


        <a href="{{ route('admin.product.index') }}" class="{{ Request::routeIs('admin.product.*') ? 'active' : '' }}">
            <i class="bi bi-box"></i> Product
        </a>

        <a href="{{ route('admin.stokbahan.index') }}" class="{{ Request::routeIs('admin.stokbahan.*') ? 'active' : '' }}">
            <i class="bi bi-archive"></i> Stok Bahan
        </a>

        <a href="{{ route('admin.orders.index') }}" class="{{ Request::routeIs('admin.orders.index') ? 'active' : '' }}">
            <i class="bi-border-all"></i> List Pesanan
        </a>

        <a href="{{ route('admin.orders.history') }}" class="{{ Request::routeIs('admin.orders.history') ? 'active' : '' }}">
            <i class="bi-clock-history"></i> Riwayat Pesanan
        </a>

        <a href="{{ route('admin.credits.index') }}" class="{{ Request::routeIs('admin.credits.index*') ? 'active' : '' }}">
            <i class="bi bi-credit-card"></i> Kredit
        </a>

        <a href="{{ route('admin.credits.history') }}" class="{{ Request::routeIs('admin.credits.history') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i> Riwayat Kredit
        </a>

        <a href="{{ route('admin.user.index') }}" class="{{ Request::routeIs('admin.user.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> User
        </a>



        <a href="{{ route('admin.laporan.index') }}"
   class="{{ Request::routeIs('admin.laporan.index') ? 'active' : '' }}">
    <i class="bi bi-cash-stack"></i> Laporan Keuangan
</a>
</ul>
    </div>

    <!-- Content -->
    <div class="flex-grow-1">
        <!-- Header -->
        <div class="header d-flex justify-content-between align-items-center">
            <h4 class="m-0">Dashboard</h4>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn btn-light btn-sm">Logout</button>
            </form>
        </div>

        <!-- Main Content -->
        <div class="p-4">
            @yield('content')
        </div>
    </div>
</div>

<!-- Bootstrap JS tambahan sebelum </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
