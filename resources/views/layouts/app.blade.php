<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SIA Penjualan Buah</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <style>
        :root {
            --primary-color: #1a237e;
            --secondary-color: #3949ab;
            --accent-color: #ff4081;
            --success-color: #4caf50;
            --warning-color: #ff9800;
            --danger-color: #f44336;
            --sidebar-width: 280px;
            --gradient-primary: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
            --gradient-success: linear-gradient(135deg, #4caf50 0%, #8bc34a 100%);
            --gradient-warning: linear-gradient(135deg, #ff9800 0%, #ff5722 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            color: #333;
        }
        
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--gradient-primary);
            padding: 0;
            z-index: 1000;
            box-shadow: 5px 0 15px rgba(0, 0, 0, 0.1);
            overflow-y: auto;
        }
        
        .sidebar-brand {
            padding: 25px 20px;
            background: rgba(0, 0, 0, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .brand-content {
            display: flex;
            align-items: center;
            color: white;
            text-decoration: none;
        }
        
        .brand-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }
        
        .brand-text h3 {
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
            letter-spacing: 0.5px;
        }
        
        .brand-text small {
            opacity: 0.8;
            font-size: 0.85rem;
        }
        
        /* Quick Access - REVISI */
        .quick-access {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .quick-access-title {
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
            margin-bottom: 12px;
            padding: 0 5px;
        }
        
        .quick-access-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
        }
        
        .quick-access-item {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            padding: 8px;
            text-align: center;
            transition: all 0.2s ease;
            cursor: pointer;
            border: 1px solid transparent;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 65px;
        }
        
        .quick-access-item:hover {
            background: rgba(255, 255, 255, 0.12);
            transform: translateY(-1px);
            border-color: rgba(255, 255, 255, 0.15);
        }
        
        .quick-access-icon {
            width: 28px;
            height: 28px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 5px;
            font-size: 0.8rem;
            color: white;
        }
        
        .quick-access-label {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.7rem;
            font-weight: 500;
            line-height: 1.2;
            text-align: center;
        }
        
        .sidebar-nav {
            padding: 15px 0;
        }
        
        .nav-title {
            padding: 15px 25px 10px;
            color: rgba(255, 255, 255, 0.6);
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 600;
        }
        
        .nav-item {
            margin: 3px 15px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(3px);
        }
        
        .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
        }
        
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--accent-color);
        }
        
        .nav-icon {
            width: 20px;
            text-align: center;
            margin-right: 12px;
            font-size: 0.95rem;
            opacity: 0.9;
        }
        
        .nav-text {
            flex: 1;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .badge-nav {
            background: var(--accent-color);
            color: white;
            padding: 2px 6px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 5px;
        }
        
        /* Dropdown Menu untuk Laporan */
        .nav-dropdown {
            margin: 3px 15px;
        }
        
        .nav-dropdown-toggle {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s ease;
            position: relative;
            cursor: pointer;
            width: 100%;
            border: none;
            background: transparent;
        }
        
        .nav-dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
        }
        
        .nav-dropdown-toggle.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }
        
        .nav-dropdown-toggle::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            border: none;
            transition: transform 0.2s;
            margin-left: auto;
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        .nav-dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }
        
        .nav-dropdown-menu {
            background: rgba(0, 0, 0, 0.2);
            border: none;
            border-radius: 8px;
            padding: 5px 0;
            margin: 5px 0;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .nav-dropdown-item {
            padding: 8px 15px 8px 35px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.2s ease;
            font-size: 0.85rem;
            display: block;
            border-radius: 5px;
            margin: 2px 8px;
        }
        
        .nav-dropdown-item:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(3px);
        }
        
        .nav-dropdown-item.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }
        
        .nav-dropdown-divider {
            border-color: rgba(255, 255, 255, 0.1);
            margin: 5px 15px;
        }
        
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: all 0.3s ease;
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
            
            .overlay.show {
                display: block;
            }
            
            .quick-access-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        /* Navbar Top */
        .navbar-top {
            background: white;
            padding: 12px 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
            border-radius: 0 0 15px 15px;
        }
        
        .sidebar-toggle {
            border: none;
            background: none;
            color: var(--primary-color);
            font-size: 1.3rem;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 6px;
            transition: all 0.2s;
        }
        
        .sidebar-toggle:hover {
            background: #f5f5f5;
        }
        
        .user-dropdown .dropdown-toggle {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #333;
            padding: 6px 12px;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .user-dropdown .dropdown-toggle:hover {
            background: #f5f5f5;
        }
        
        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: var(--gradient-primary);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 1rem;
            margin-right: 10px;
        }
        
        .user-info h6 {
            margin: 0;
            font-weight: 600;
            font-size: 0.95rem;
        }
        
        .user-info small {
            color: #666;
            font-size: 0.8rem;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
            border-radius: 12px;
            padding: 8px;
            min-width: 220px;
        }
        
        .dropdown-item {
            padding: 8px 12px;
            border-radius: 6px;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            font-size: 0.9rem;
        }
        
        .dropdown-item i {
            width: 18px;
            margin-right: 8px;
            color: #666;
            font-size: 0.9rem;
        }
        
        .dropdown-item:hover {
            background: #f8f9fa;
            color: var(--primary-color);
        }
        
        /* Content Area */
        .content-wrapper {
            padding: 25px;
        }
        
        .page-header {
            margin-bottom: 25px;
        }
        
        .page-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 8px;
        }
        
        .page-subtitle {
            color: #666;
            font-size: 1rem;
        }
        
        .breadcrumb {
            background: none;
            padding: 0;
            margin-bottom: 15px;
        }
        
        .breadcrumb-item {
            font-size: 0.9rem;
        }
        
        .breadcrumb-item a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }
        
        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            transition: all 0.2s ease;
            border: none;
            height: 100%;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
            background: var(--gradient-primary);
            color: white;
        }
        
        .stat-icon.success {
            background: var(--gradient-success);
        }
        
        .stat-icon.warning {
            background: var(--gradient-warning);
        }
        
        .stat-icon.danger {
            background: linear-gradient(135deg, #f44336 0%, #e91e63 100%);
        }
        
        .stat-content h3 {
            font-size: 1.8rem;
            font-weight: 700;
            margin-bottom: 5px;
            color: #333;
        }
        
        .stat-content p {
            color: #666;
            margin: 0;
            font-size: 0.9rem;
        }
        
        .stat-change {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-top: 8px;
        }
        
        .stat-change.positive {
            background: rgba(76, 175, 80, 0.12);
            color: #4caf50;
        }
        
        .stat-change.negative {
            background: rgba(244, 67, 54, 0.12);
            color: #f44336;
        }
        
        /* Tables */
        .table-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
        }
        
        .table-header {
            padding: 15px 20px;
            background: #f8f9fa;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-title {
            margin: 0;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
        }
        
        .table {
            margin: 0;
            font-size: 0.9rem;
        }
        
        .table thead th {
            border-bottom: 2px solid #dee2e6;
            font-weight: 600;
            color: #555;
            padding: 12px;
            background: #f8f9fa;
            font-size: 0.9rem;
        }
        
        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            border-color: #eee;
            font-size: 0.9rem;
        }
        
        .table tbody tr:hover {
            background-color: #f8f9fa;
        }
        
        /* Badges */
        .badge {
            padding: 4px 8px;
            border-radius: 16px;
            font-weight: 600;
            font-size: 0.8rem;
        }
        
        .badge-success {
            background: rgba(76, 175, 80, 0.12);
            color: #4caf50;
        }
        
        .badge-warning {
            background: rgba(255, 152, 0, 0.12);
            color: #ff9800;
        }
        
        .badge-danger {
            background: rgba(244, 67, 54, 0.12);
            color: #f44336;
        }
        
        .badge-info {
            background: rgba(33, 150, 243, 0.12);
            color: #2196f3;
        }
        
        /* Buttons */
        .btn {
            border-radius: 8px;
            padding: 8px 20px;
            font-weight: 600;
            border: none;
            transition: all 0.2s ease;
            font-size: 0.9rem;
        }
        
        .btn-primary {
            background: var(--gradient-primary);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 35, 126, 0.25);
        }
        
        .btn-success {
            background: var(--gradient-success);
            border: none;
        }
        
        .btn-lg {
            padding: 10px 25px;
            font-size: 1rem;
        }
        
        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
            font-weight: 600;
            color: var(--primary-color);
            font-size: 1.1rem;
        }
        
        .card-body {
            padding: 20px;
        }
        
        /* Form Controls */
        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 10px 12px;
            transition: all 0.2s;
            font-size: 0.9rem;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(26, 35, 126, 0.2);
        }
        
        .form-label {
            font-weight: 600;
            color: #555;
            margin-bottom: 6px;
            font-size: 0.9rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .content-wrapper {
                padding: 15px;
            }
            
            .page-title {
                font-size: 1.4rem;
            }
            
            .table-responsive {
                border-radius: 8px;
            }
            
            .quick-access-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease forwards;
        }
        
        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: var(--primary-color);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: var(--secondary-color);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-content">
                <div class="brand-icon">
                    <i class="fas fa-apple-alt"></i>
                </div>
                <div class="brand-text">
                    <h3>SIA Buah</h3>
                    <small>Sistem Informasi Akuntansi</small>
                </div>
            </a>
        </div>
        
        <!-- Quick Access - REVISI -->
        <div class="quick-access">
            <div class="quick-access-title">Akses Cepat</div>
            <div class="quick-access-grid">
                <div class="quick-access-item" onclick="location.href='{{ route('penjualan.create') }}'">
                    <div class="quick-access-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="quick-access-label">Kasir</div>
                </div>
                <div class="quick-access-item" onclick="location.href='{{ route('produk.create') }}'">
                    <div class="quick-access-icon">
                        <i class="fas fa-plus"></i>
                    </div>
                    <div class="quick-access-label">Produk</div>
                </div>
                <div class="quick-access-item" onclick="location.href='{{ route('laporan.dashboard') }}'">
                    <div class="quick-access-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="quick-access-label">Laporan</div>
                </div>
                <div class="quick-access-item" onclick="location.href='{{ route('pelanggan.create') }}'">
                    <div class="quick-access-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="quick-access-label">Pelanggan</div>
                </div>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-title">Menu Utama</div>
            
            <div class="nav-item">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="nav-text">Dashboard</div>
                </a>
            </div>
            
            <div class="nav-item">
                <a href="{{ route('penjualan.create') }}" class="nav-link {{ request()->routeIs('penjualan.create') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="nav-text">Kasir</div>
                </a>
            </div>
            
            <div class="nav-title">Transaksi</div>
            
            <div class="nav-item">
                <a href="{{ route('penjualan.index') }}" class="nav-link {{ request()->routeIs('penjualan.*') && !request()->routeIs('penjualan.create') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="nav-text">Penjualan</div>
                </a>
            </div>
            
            <div class="nav-title">Pengelolaan Produk & Pelanggan</div>
            
            <div class="nav-item">
                <a href="{{ route('produk.index') }}" class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="nav-text">Produk</div>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pelanggan.index') }}" class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="nav-text">Pelanggan</div>
                </a>
            </div>
            <div class="nav-title">Laporan</div>
            
            <!-- Menu Laporan Utama (Dashboard Laporan) -->
            <div class="nav-item">
                <a href="{{ route('laporan.dashboard') }}" class="nav-link {{ request()->routeIs('laporan.dashboard') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <div class="nav-text">Dashboard Laporan</div>
                </a>
            </div>
            
            <!-- Dropdown untuk Laporan Detail -->
            <div class="nav-dropdown">
                <button class="nav-dropdown-toggle {{ request()->routeIs('laporan.penjualan') || request()->routeIs('laporan.produk') || request()->routeIs('laporan.pelanggan') || request()->routeIs('laporan.keuangan') ? 'active' : '' }}" 
                        data-bs-toggle="collapse" 
                        data-bs-target="#reportCollapse"
                        aria-expanded="{{ request()->routeIs('laporan.penjualan') || request()->routeIs('laporan.produk') || request()->routeIs('laporan.pelanggan') || request()->routeIs('laporan.keuangan') ? 'true' : 'false' }}">
                    <div class="nav-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <div class="nav-text">Laporan Detail</div>
                </button>
                
                <div class="collapse {{ request()->routeIs('laporan.penjualan') || request()->routeIs('laporan.produk') || request()->routeIs('laporan.pelanggan') || request()->routeIs('laporan.keuangan') ? 'show' : '' }}" 
                     id="reportCollapse">
                    <div class="nav-dropdown-menu">
                        <a href="{{ route('laporan.penjualan') }}" 
                           class="nav-dropdown-item {{ request()->routeIs('laporan.penjualan') ? 'active' : '' }}">
                            <i class="fas fa-shopping-cart me-2"></i>Laporan Penjualan
                        </a>
                        <a href="{{ route('laporan.produk') }}" 
                           class="nav-dropdown-item {{ request()->routeIs('laporan.produk') ? 'active' : '' }}">
                            <i class="fas fa-boxes me-2"></i>Laporan Produk
                        </a>
                        <a href="{{ route('laporan.pelanggan') }}" 
                           class="nav-dropdown-item {{ request()->routeIs('laporan.pelanggan') ? 'active' : '' }}">
                            <i class="fas fa-users me-2"></i>Laporan Pelanggan
                        </a>
                        <a href="{{ route('laporan.keuangan') }}" 
                           class="nav-dropdown-item {{ request()->routeIs('laporan.keuangan') ? 'active' : '' }}">
                            <i class="fas fa-chart-pie me-2"></i>Laporan Keuangan
                        </a>
                        <div class="nav-dropdown-divider"></div>
                        <a href="{{ route('laporan.dashboard') }}" 
                           class="nav-dropdown-item {{ request()->routeIs('laporan.dashboard') ? 'active' : '' }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Laporan
                        </a>
                    </div>
                </div>
            </div>
            
            @if(auth()->check() && auth()->user()->role == 'admin')
            <div class="nav-title">Administrasi</div>
            
            <div class="nav-item">
                <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <div class="nav-text">Pengguna</div>
                </a>
            </div>
            @endif
            
            @if(auth()->check() && auth()->user()->role == 'admin')
            <div class="nav-title">Akuntansi</div>
            
            <div class="nav-item">
                <a href="{{ route('akuntansi.jurnal') }}" class="nav-link {{ request()->routeIs('akuntansi.*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-book"></i>
                    </div>
                    <div class="nav-text">Akuntansi</div>
                </a>
            </div>
            @endif
        </div>
    </div>
    
    <!-- Overlay for Mobile -->
    <div class="overlay"></div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar-top">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="d-flex align-items-center">
                        <button class="sidebar-toggle d-lg-none me-3">
                            <i class="fas fa-bars"></i>
                        </button>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                @yield('breadcrumb')
                            </ol>
                        </nav>
                    </div>
                    
                    <div class="user-dropdown dropdown">
                        <a class="dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <div class="user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                            <div class="user-info">
                                <h6>{{ auth()->user()->name }}</h6>
                                <small>{{ ucfirst(auth()->user()->role) }}</small>
                            </div>
                            <i class="fas fa-chevron-down ms-2"></i>
                        </a>
                        
                        <div class="dropdown-menu dropdown-menu-end">
                            <div class="dropdown-header">
                                <h6 class="mb-0">{{ auth()->user()->name }}</h6>
                                <small>{{ auth()->user()->email }}</small>
                            </div>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-user me-2"></i>Profil Saya
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-cog me-2"></i>Pengaturan
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        
        <!-- Content -->
        <div class="content-wrapper fade-in">
            <div class="page-header">
                <h1 class="page-title">@yield('page-title', 'Dashboard')</h1>
                <p class="page-subtitle">@yield('page-subtitle', 'Sistem Informasi Akuntansi Penjualan Buah')</p>
            </div>
            
            @yield('content')
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Toggle sidebar di mobile
        $(document).ready(function() {
            $('.sidebar-toggle').click(function(e) {
                e.preventDefault();
                $('.sidebar').toggleClass('show');
                $('.overlay').toggleClass('show');
            });
            
            $('.overlay').click(function() {
                $('.sidebar').removeClass('show');
                $('.overlay').removeClass('show');
            });
            
            // Tutup sidebar saat klik link di mobile
            if ($(window).width() < 992) {
                $('.sidebar .nav-link, .nav-dropdown-item').click(function() {
                    $('.sidebar').removeClass('show');
                    $('.overlay').removeClass('show');
                });
            }
            
            // Inisialisasi DataTables dengan responsive
            $('.data-table').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
                pageLength: 10,
                order: [[0, 'desc']]
            });
            
            // Inisialisasi Select2 dengan tema yang lebih baik
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih opsi...'
            });
            
            // Animasi untuk stat cards
            $('.stat-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-3px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
            // Animasi untuk quick access items
            $('.quick-access-item').hover(
                function() {
                    $(this).css('transform', 'translateY(-1px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
            // SweetAlert2 konfigurasi global
            window.Swal = Swal;
            
            // Toast notification
            window.showToast = function(type, message) {
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });
                
                Toast.fire({
                    icon: type,
                    title: message
                });
            };
            
            // Confirm dialog
            window.confirmAction = function(title, text, callback) {
                Swal.fire({
                    title: title,
                    text: text,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Lanjutkan!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed && typeof callback === 'function') {
                        callback();
                    }
                });
            };
            
            // Quick access click effects
            $('.quick-access-item').click(function() {
                $(this).css({
                    'transform': 'scale(0.95)',
                    'transition': 'all 0.1s'
                });
                setTimeout(() => {
                    $(this).css({
                        'transform': 'scale(1)',
                        'transition': 'all 0.2s'
                    });
                }, 100);
            });
            
            // Auto-expand dropdown laporan jika sedang di halaman laporan
            const isReportPage = window.location.pathname.includes('/laporan/');
            if (isReportPage) {
                const reportToggle = document.querySelector('[data-bs-target="#reportCollapse"]');
                if (reportToggle) {
                    setTimeout(() => {
                        reportToggle.setAttribute('aria-expanded', 'true');
                        const collapseElement = document.getElementById('reportCollapse');
                        if (collapseElement) {
                            collapseElement.classList.add('show');
                        }
                    }, 100);
                }
            }
        });
        
        // Update copyright year
        document.addEventListener('DOMContentLoaded', function() {
            const yearSpan = document.getElementById('currentYear');
            if (yearSpan) {
                yearSpan.textContent = new Date().getFullYear();
            }
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            $('.alert:not(.alert-permanent)').fadeOut('slow');
        }, 5000);
    </script>
    
    @stack('scripts')
</body>
</html>