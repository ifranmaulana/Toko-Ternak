<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Toko Ternak - Manajemen Toko Pakan Ternak</title>
    
    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    
    <style>
        :root {
            --font-display: 'Outfit', 'Inter', sans-serif;
            --font-body: 'Inter', sans-serif;
            
            /* Curated Color Palette */
            --bg-body: #f8fafc;
            --bg-card: #ffffff;
            --sidebar-width: 260px;
            
            --primary: #10b981; /* Premium Emerald Green */
            --primary-dark: #059669;
            --primary-light: #d1fae5;
            
            --dark-sidebar: #0f172a; /* Deep Slate Blue */
            --dark-sidebar-hover: #1e293b;
            
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
        }

        body {
            font-family: var(--font-body);
            background-color: var(--bg-body);
            color: var(--text-main);
            margin: 0;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6, .brand-logo {
            font-family: var(--font-display);
            font-weight: 600;
        }

        /* Sidebar Style */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            background-color: var(--dark-sidebar);
            color: #f8fafc;
            z-index: 100;
            transition: all 0.3s ease;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        .brand-section {
            padding: 1.5rem;
            border-bottom: 1px solid #1e293b;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }

        .brand-logo {
            font-size: 1.25rem;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-menu {
            padding: 1rem 0;
            list-style: none;
            margin: 0;
        }

        .menu-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
            padding: 0.75rem 1.5rem 0.25rem;
            font-weight: 700;
        }

        .menu-item a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.5rem;
            color: #94a3b8;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 4px solid transparent;
            font-size: 0.95rem;
        }

        .menu-item a:hover {
            background-color: var(--dark-sidebar-hover);
            color: #ffffff;
        }

        .menu-item.active a {
            background-color: var(--dark-sidebar-hover);
            color: var(--primary);
            border-left-color: var(--primary);
            font-weight: 500;
        }

        .menu-item i {
            font-size: 1.1rem;
        }

        /* Main Content Layout */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .top-navbar {
            background-color: white;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .content-area {
            flex: 1;
            padding: 2rem;
        }

        /* Modern Styling Elements */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.01);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            overflow: hidden;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid var(--border-color);
            padding: 1.25rem 1.5rem;
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--primary);
            border-color: var(--primary);
            font-weight: 500;
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-1px);
        }

        .btn-outline-primary {
            color: var(--primary);
            border-color: var(--primary);
            border-radius: 8px;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-control, .form-select {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.6rem 0.9rem;
            transition: border-color 0.2s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.15);
        }

        /* Modern Table Style */
        .table-responsive {
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: white;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background-color: #f8fafc;
            color: var(--text-muted);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .table td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
        }

        .table tr:last-child td {
            border-bottom: 0;
        }

        /* Alerts Custom */
        .alert {
            border-radius: 10px;
            border: 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        
        .alert-success {
            background-color: var(--primary-light);
            color: var(--primary-dark);
        }

        /* Badge Custom */
        .badge-member {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            font-weight: 600;
            padding: 0.4em 0.8em;
            border-radius: 20px;
        }

        /* Soft fade-in animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in-content {
            animation: fadeIn 0.35s ease-out forwards;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="brand-section">
            <a href="{{ route('dashboard') }}" class="brand-logo">
                <i class="bi bi-egg-fried"></i>
                <span>Toko Ternak</span>
            </a>
        </div>
        
        <ul class="sidebar-menu">
            <li class="menu-item {{ Request::is('/') ? 'active' : '' }}">
                <a href="{{ route('dashboard') }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <li class="menu-title">Transaksi</li>
            <li class="menu-item {{ Request::is('transaksi*') ? 'active' : '' }}">
                <a href="{{ route('transaksi.index') }}">
                    <i class="bi bi-cart-dash-fill"></i>
                    <span>Penjualan</span>
                </a>
            </li>

            @if(session('user_role') === 'ADMIN')
                <li class="menu-title">Data Master</li>
                <li class="menu-item {{ Request::is('kategori*') ? 'active' : '' }}">
                    <a href="{{ route('kategori.index') }}">
                        <i class="bi bi-tags-fill"></i>
                        <span>Kategori Pakan</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::is('pakan*') ? 'active' : '' }}">
                    <a href="{{ route('pakan.index') }}">
                        <i class="bi bi-box-seam-fill"></i>
                        <span>Produk Pakan</span>
                    </a>
                </li>
                <li class="menu-item {{ Request::is('pelanggan*') ? 'active' : '' }}">
                    <a href="{{ route('pelanggan.index') }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Pelanggan</span>
                    </a>
                </li>
            @endif

            <li class="menu-title">Laporan</li>
            <li class="menu-item {{ Request::is('laporan/penjualan*') ? 'active' : '' }}">
                <a href="{{ route('laporan.penjualan') }}">
                    <i class="bi bi-file-earmark-bar-graph-fill"></i>
                    <span>Laporan Penjualan</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('laporan/stok*') ? 'active' : '' }}">
                <a href="{{ route('laporan.stok') }}">
                    <i class="bi bi-file-earmark-spreadsheet-fill"></i>
                    <span>Laporan Stok</span>
                </a>
            </li>
            <li class="menu-item {{ Request::is('laporan/audit*') ? 'active' : '' }}">
                <a href="{{ route('laporan.audit') }}">
                    <i class="bi bi-shield-lock-fill"></i>
                    <span>Audit Log</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <h5 class="m-0 text-capitalize text-muted small">
                    <i class="bi bi-calendar-event me-1"></i> {{ date('d F Y') }}
                </h5>
            </div>
            
            <div class="dropdown">
                <button class="btn btn-link text-decoration-none dropdown-toggle text-dark d-flex align-items-center gap-2 p-0 border-0" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <div class="bg-emerald text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                        <span class="fw-bold">{{ strtoupper(substr(session('user_name', 'U'), 0, 1)) }}</span>
                    </div>
                    <div class="text-start d-none d-md-block">
                        <div class="fw-semibold" style="font-size: 0.9rem; line-height: 1.1;">{{ session('user_name') }}</div>
                        <span class="text-muted small" style="font-size: 0.75rem;">{{ session('user_role') }}</span>
                    </div>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm mt-2" aria-labelledby="userDropdown">
                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger d-flex align-items-center gap-2">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Content Area -->
        <div class="content-area">
            <!-- Toast / Alerts -->
            @if(session('success'))
                <div class="alert alert-success d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger d-flex align-items-center gap-2 alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Main Content Grid -->
            <div class="fade-in-content">
                @yield('content')
            </div>
        </div>

    </div>

    <!-- Bootstrap 5 JS Bundle CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @yield('scripts')
</body>
</html>
