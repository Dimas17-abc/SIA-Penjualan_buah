@extends('layouts.app')

@section('title', 'Dashboard Laporan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Dashboard Analisis Lengkap')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Dashboard Laporan</li>
@endsection

@push('styles')
<style>
    .stat-card {
        transition: all 0.3s ease;
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 22px;
    }
    
    .stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.2;
    }
    
    .stat-label {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 500;
    }
    
    .card-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    
    .badge-stat {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0, 123, 255, 0.05);
    }
    
    .progress-thin {
        height: 5px;
        border-radius: 3px;
    }
    
    .chart-container {
        position: relative;
        height: 300px;
    }
    
    .custom-bg-success-light {
        background-color: rgba(28, 200, 138, 0.1) !important;
    }
    
    .custom-bg-info-light {
        background-color: rgba(54, 185, 204, 0.1) !important;
    }
    
    .custom-bg-danger-light {
        background-color: rgba(231, 74, 59, 0.1) !important;
    }
    
    .small-stat {
        margin-bottom: 1rem;
    }
</style>
@endpush

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow">
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 fw-bold">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard Laporan Sistem
                        </h5>
                        <p class="mb-0 small opacity-75">Analisis komprehensif seluruh data sistem</p>
                    </div>
                    <div class="d-flex gap-2">
                        <!-- Filter Form -->
                        <form method="GET" action="{{ route('laporan.dashboard') }}" class="d-flex gap-2">
                            <div class="input-group input-group-sm" style="width: 250px;">
                                <span class="input-group-text">
                                    <i class="fas fa-calendar"></i>
                                </span>
                                <input type="date" name="start_date" class="form-control" value="{{ $startDate }}">
                                <span class="input-group-text">s/d</span>
                                <input type="date" name="end_date" class="form-control" value="{{ $endDate }}">
                                <button class="btn btn-primary" type="submit">
                                    <i class="fas fa-filter"></i>
                                </button>
                            </div>
                        </form>
                        
                        <!-- <div class="dropdown">
                            <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-cog me-1"></i>Aksi
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#" onclick="printDashboard()">
                                    <i class="fas fa-print me-2"></i>Print Dashboard
                                </a></li>
                                <li><a class="dropdown-item" href="#" onclick="exportDashboard()">
                                    <i class="fas fa-file-excel me-2"></i>Export ke Excel
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.penjualan') }}">
                                    <i class="fas fa-chart-line me-2"></i>Laporan Penjualan
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.produk') }}">
                                    <i class="fas fa-boxes me-2"></i>Laporan Produk
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.pelanggan') }}">
                                    <i class="fas fa-users me-2"></i>Laporan Pelanggan
                                </a></li>
                                <li><a class="dropdown-item" href="{{ route('laporan.keuangan') }}">
                                    <i class="fas fa-chart-pie me-2"></i>Laporan Keuangan
                                </a></li>
                            </ul>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Utama -->
<div class="row mb-4">
    <!-- Total Penjualan -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-primary">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">TOTAL PENJUALAN</div>
                        <div class="stat-value text-primary">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-receipt me-1"></i>{{ $totalTransaksi }} transaksi
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-primary" style="width: 85%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laba Kotor -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-success">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">LABA KOTOR</div>
                        <div class="stat-value text-success">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-percentage me-1"></i>Margin: {{ number_format($marginLaba, 2) }}%
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon bg-success bg-opacity-10 text-success">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-success" style="width: {{ min($marginLaba, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- HPP (Biaya Buah Terjual) -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-danger">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">HPP (Biaya Buah Terjual)</div>
                        <div class="stat-value text-danger">Rp {{ number_format($hpp, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-money-bill-wave me-1"></i>Untuk {{ $totalProdukTerjual }} buah terjual
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                            <i class="fas fa-calculator"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    @php
                        $hppPercentage = $totalPenjualan > 0 ? ($hpp / $totalPenjualan) * 100 : 0;
                    @endphp
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-danger" style="width: {{ min($hppPercentage, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pelanggan Aktif (Total Pelanggan Terdaftar) -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-purple">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">TOTAL PELANGGAN</div>
                        <div class="stat-value" style="color: #6f42c1;">{{ $totalPelangganTerdaftar }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-users me-1"></i>{{ $pelangganBerpiutang }} berpiutang
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon" style="background-color: rgba(111, 66, 193, 0.1); color: #6f42c1;">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress progress-thin">
                        <div class="progress-bar" style="width: {{ min(($totalPelangganTerdaftar/100)*100, 100) }}%; background-color: #6f42c1;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Tambahan -->
<div class="row mb-4">
    <!-- Nilai Stok Saat Ini -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-teal">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">NILAI STOK SAAT INI</div>
                        <div class="stat-value" style="color: #20c997;">Rp {{ number_format($totalNilaiStok, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-warehouse me-1"></i>{{ $totalStokTersedia }} Kg buah tersedia
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon" style="background-color: rgba(32, 201, 151, 0.1); color: #20c997;">
                            <i class="fas fa-dolly"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    @php
                        $stokPercentage = ($totalNilaiStok + $totalPenjualan) > 0 
                            ? ($totalNilaiStok / ($totalNilaiStok + $totalPenjualan)) * 100 
                            : 0;
                    @endphp
                    <div class="progress progress-thin">
                        <div class="progress-bar" style="width: {{ min($stokPercentage, 100) }}%; background-color: #20c997;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Produk Terjual -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-info">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">TOTAL BUAH TERJUAL</div>
                        <div class="stat-value text-info">{{ number_format($totalProdukTerjual) }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-shopping-basket me-1"></i>{{ $totalTransaksi }} transaksi
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon bg-info bg-opacity-10 text-info">
                            <i class="fas fa-boxes"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    @php
                        $terjualPercentage = ($totalProdukTerjual + $totalStokTersedia) > 0 
                            ? ($totalProdukTerjual / ($totalProdukTerjual + $totalStokTersedia)) * 100 
                            : 0;
                    @endphp
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-info" style="width: {{ min($terjualPercentage, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Piutang -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-pink">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">PIUTANG</div>
                        <div class="stat-value" style="color: #e83e8c;">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-exclamation-triangle me-1"></i>{{ $pelangganBerpiutang }} pelanggan
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon" style="background-color: rgba(232, 62, 140, 0.1); color: #e83e8c;">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    <div class="progress progress-thin">
                        <div class="progress-bar" style="width: {{ min(($pelangganBerpiutang/10)*100, 100) }}%; background-color: #e83e8c;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Rata-rata Harga Beli -->
    <div class="col-xl-3 col-md-6 mb-4 small-stat">
        <div class="card stat-card border-start-warning">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="stat-label">RATA-RATA HARGA BELI</div>
                        <div class="stat-value text-warning">Rp {{ number_format($rataHargaBeli, 0, ',', '.') }}</div>
                        <div class="small text-muted">
                            <i class="fas fa-tag me-1"></i>per buah
                        </div>
                    </div>
                    <div class="col-4 text-end">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                    </div>
                </div>
                <div class="mt-2">
                    @php
                        $hargaPercentage = ($rataHargaBeli / 50000) * 100; // Anggap maksimal Rp 50.000 per buah
                    @endphp
                    <div class="progress progress-thin">
                        <div class="progress-bar bg-warning" style="width: {{ min($hargaPercentage, 100) }}%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik dan Analisis -->
<div class="row mb-4">
    <!-- Grafik Investasi vs Penjualan -->
    <div class="col-xl-8 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">
                    <i class="fas fa-chart-line me-2"></i>Trend Penjualan vs Laba Kotor
                    <small class="ms-2 text-muted">
                        {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}
                    </small>
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="salesProfitChart"></canvas>
                </div>
                <div class="row mt-3 text-center">
                    <div class="col-6">
                        <div class="h5 fw-bold text-primary">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</div>
                        <small class="text-muted">Total Penjualan</small>
                    </div>
                    <div class="col-6">
                        <div class="h5 fw-bold text-success">Rp {{ number_format($labaKotor, 0, ',', '.') }}</div>
                        <small class="text-muted">Total Laba Kotor</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Analisis Profitabilitas -->
    <div class="col-xl-4 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">
                    <i class="fas fa-apple-alt me-2"></i>Analisis Profitabilitas
                </h6>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">Struktur Biaya (%)</h6>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-success">Laba Kotor</span>
                            <span class="fw-bold">{{ number_format($marginLaba, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: {{ min($marginLaba, 100) }}%"></div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-danger">HPP</span>
                            <span class="fw-bold">{{ number_format($rasioHPP, 1) }}%</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-danger" style="width: {{ min($rasioHPP, 100) }}%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <h6 class="fw-bold mb-3">Perbandingan Unit</h6>
                    <div class="mb-2">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-primary">Buah Terjual</span>
                            <span class="fw-bold">{{ number_format($totalProdukTerjual) }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            @php
                                $totalUnit = $totalProdukTerjual + $totalStokTersedia;
                                $terjualPercent = $totalUnit > 0 ? ($totalProdukTerjual / $totalUnit) * 100 : 0;
                            @endphp
                            <div class="progress-bar bg-primary" style="width: {{ $terjualPercent }}%"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-warning">Sisa Stok</span>
                            <span class="fw-bold">{{ number_format($totalStokTersedia) }}</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            @php
                                $stokPercent = $totalUnit > 0 ? ($totalStokTersedia / $totalUnit) * 100 : 0;
                            @endphp
                            <div class="progress-bar bg-warning" style="width: {{ $stokPercent }}%"></div>
                        </div>
                    </div>
                </div>
                
                <div class="alert {{ $labaKotor >= 0 ? 'alert-success' : 'alert-danger' }}">
                    <div class="d-flex justify-content-between">
                        <span>Laba Kotor:</span>
                        <span class="fw-bold">Rp {{ number_format($labaKotor, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mt-1">
                        <span>Margin Laba:</span>
                        <span class="fw-bold">{{ number_format($marginLaba, 2) }}%</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Detail -->
<div class="row mb-4">
    <!-- Top Produk Terjual dengan HPP -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">
                    <i class="fas fa-star me-2"></i>Top 5 Buah Terjual dengan Analisis
                </h6>
                <a href="{{ route('laporan.produk') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Buah</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-end">HPP</th>
                                <th class="text-end pe-3">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProduk as $produk)
                            @php
                                $hppProduk = $produk->total_hpp ?? 0;
                                $profit = $produk->total_pendapatan - $hppProduk;
                                $margin = $produk->total_pendapatan > 0 ? round(($profit / $produk->total_pendapatan) * 100, 1) : 0;
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ $produk->total_terjual }}</span>
                                </td>
                                <td class="text-end">
                                    <small class="text-danger">Rp {{ number_format($hppProduk, 0, ',', '.') }}</small>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="fw-semibold">Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}</div>
                                    <small class="{{ $margin >= 0 ? 'text-success' : 'text-danger' }}">
                                        {{ $margin }}% margin
                                    </small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    <span class="text-muted">Tidak ada data penjualan</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Pelanggan -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">
                    <i class="fas fa-crown me-2"></i>Top 5 Pelanggan
                </h6>
                <a href="{{ route('laporan.pelanggan') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Pelanggan</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Transaksi</th>
                                <th class="text-end pe-3">Total Belanja</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPelanggan as $pelanggan)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold">{{ $pelanggan->nama_pelanggan }}</div>
                                </td>
                                <td class="text-center">
                                    @if($pelanggan->tipe == 'grosir')
                                    <span class="badge bg-success">Grosir</span>
                                    @elseif($pelanggan->tipe == 'reseller')
                                    <span class="badge bg-primary">Reseller</span>
                                    @else
                                    <span class="badge bg-secondary">Retail</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-info">{{ $pelanggan->total_transaksi }}</span>
                                </td>
                                <td class="text-end pe-3 fw-semibold">
                                    Rp {{ number_format($pelanggan->total_belanja, 0, ',', '.') }}
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    <span class="text-muted">Tidak ada data pelanggan</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Detail 2 -->
<div class="row mb-4">
    <!-- Distribusi Pelanggan -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold">
                    <i class="fas fa-chart-pie me-2"></i>Distribusi Tipe Pelanggan
                </h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="customerTypeChart"></canvas>
                </div>
                <div class="mt-3">
                    @foreach($statsByCustomerType as $stat)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between">
                            <span>
                                @if($stat->tipe == 'grosir')
                                <span class="badge bg-success">{{ ucfirst($stat->tipe) }}</span>
                                @elseif($stat->tipe == 'reseller')
                                <span class="badge bg-primary">{{ ucfirst($stat->tipe) }}</span>
                                @else
                                <span class="badge bg-secondary">{{ ucfirst($stat->tipe) }}</span>
                                @endif
                            </span>
                            <span class="fw-semibold">Rp {{ number_format($stat->total_belanja, 0, ',', '.') }}</span>
                        </div>
                        <div class="small text-muted">
                            {{ $stat->total_pelanggan }} pelanggan • {{ $stat->total_transaksi }} transaksi
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    
    <!-- Piutang Tertinggi -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-danger bg-opacity-10">
                <h6 class="m-0 fw-bold text-danger">
                    <i class="fas fa-file-invoice-dollar me-2"></i>Piutang Tertinggi
                </h6>
                <a href="{{ route('penjualan.index', ['status' => 'piutang']) }}" class="btn btn-sm btn-outline-danger">
                    Kelola Piutang
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Pelanggan</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-end">Jumlah Piutang</th>
                                <th class="text-center pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topPiutang as $pelanggan)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold">{{ $pelanggan->nama_pelanggan }}</div>
                                    <small class="text-muted">{{ $pelanggan->kode_pelanggan ?? 'N/A' }}</small>
                                </td>
                                <td class="text-center">
                                    @if($pelanggan->tipe == 'grosir')
                                    <span class="badge bg-success">Grosir</span>
                                    @elseif($pelanggan->tipe == 'reseller')
                                    <span class="badge bg-primary">Reseller</span>
                                    @else
                                    <span class="badge bg-secondary">Retail</span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-danger">
                                    Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}
                                </td>
                                <td class="text-center pe-3">
                                    <span class="badge bg-danger">Belum Lunas</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    <span class="text-muted">Tidak ada piutang</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Data Penting Lainnya -->
<div class="row mb-4">
    <!-- Stok Rendah -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center bg-warning bg-opacity-10">
                <h6 class="m-0 fw-bold text-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>Stok Produk Rendah
                </h6>
                <a href="{{ route('produk.index') }}" class="btn btn-sm btn-outline-warning">
                    Kelola Stok
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Produk</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Min. Stok</th>
                                <th class="text-center pe-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($lowStockProducts as $produk)
                            @php
                                $percentage = $produk->stok_minimum > 0 
                                    ? ($produk->stok / $produk->stok_minimum) * 100 
                                    : 0;
                            @endphp
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold">{{ $produk->nama_produk }}</div>
                                    <small class="text-muted">{{ $produk->kode_produk ?? 'N/A' }}</small>
                                </td>
                                <td class="text-center">
                                    <span class="fw-bold {{ $produk->stok < $produk->stok_minimum ? 'text-danger' : 'text-warning' }}">
                                        {{ $produk->stok }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    {{ $produk->stok_minimum }}
                                </td>
                                <td class="text-center pe-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar {{ $percentage < 30 ? 'bg-danger' : 'bg-warning' }}" 
                                             style="width: {{ min($percentage, 100) }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ round($percentage, 1) }}%</small>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    <span class="text-muted">Tidak ada produk dengan stok rendah</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Transaksi Terbaru -->
    <div class="col-xl-6 col-lg-6 mb-4">
        <div class="card border-0 shadow h-100">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold">
                    <i class="fas fa-history me-2"></i>Transaksi Terbaru
                    <small class="ms-2 text-muted">10 transaksi terakhir</small>
                </h6>
                <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-outline-primary">
                    Lihat Semua
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Tanggal</th>
                                <th>Invoice</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Total</th>
                                <th class="text-center">Status</th>
                                <th class="text-center pe-3">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestTransactions as $penjualan)
                            <tr>
                                <td class="ps-3">
                                    <div>{{ date('d/m/Y', strtotime($penjualan->tanggal)) }}</div>
                                    <small class="text-muted">{{ date('H:i', strtotime($penjualan->created_at)) }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $penjualan->no_invoice ?? 'INV-' . $penjualan->id }}</div>
                                </td>
                                <td>
                                    @if($penjualan->pelanggan)
                                    <div>{{ $penjualan->pelanggan->nama_pelanggan }}</div>
                                    <small class="text-muted">{{ $penjualan->pelanggan->kode_pelanggan ?? 'N/A' }}</small>
                                    @else
                                    <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end fw-semibold">
                                    Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    @if($penjualan->status == 'selesai')
                                    <span class="badge bg-success">Selesai</span>
                                    @elseif($penjualan->status == 'piutang')
                                    <span class="badge bg-warning text-dark">Piutang</span>
                                    @else
                                    <span class="badge bg-secondary">{{ $penjualan->status }}</span>
                                    @endif
                                </td>
                                <td class="text-center pe-3">
                                    @if($penjualan->tipe_pembayaran == 'cash')
                                    <span class="badge bg-success">Cash</span>
                                    @elseif($penjualan->tipe_pembayaran == 'transfer')
                                    <span class="badge bg-primary">Transfer</span>
                                    @elseif($penjualan->tipe_pembayaran == 'piutang')
                                    <span class="badge bg-warning text-dark">Piutang</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-3">
                                    <span class="text-muted">Tidak ada transaksi</span>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats Footer -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-0 bg-light">
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h4 fw-bold text-primary">
                            Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                        </div>
                        <div class="small text-muted">Total Penjualan</div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h4 fw-bold text-success">
                            Rp {{ number_format($labaKotor, 0, ',', '.') }}
                        </div>
                        <div class="small text-muted">Laba Kotor</div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h4 fw-bold text-danger">
                            Rp {{ number_format($hpp, 0, ',', '.') }}
                        </div>
                        <div class="small text-muted">Total HPP</div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h4 fw-bold" style="color: #6f42c1;">
                            {{ $totalPelangganTerdaftar }}
                        </div>
                        <div class="small text-muted">Total Pelanggan</div>
                    </div>
                </div>
                <div class="row text-center mt-3">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h5 fw-bold text-info">
                            {{ number_format($totalProdukTerjual) }}
                        </div>
                        <div class="small text-muted">Buah Terjual</div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h5 fw-bold text-warning">
                            {{ number_format($totalStokTersedia) }}
                        </div>
                        <div class="small text-muted">Sisa Stok (unit)</div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h5 fw-bold" style="color: #e83e8c;">
                            Rp {{ number_format($totalPiutang, 0, ',', '.') }}
                        </div>
                        <div class="small text-muted">Total Piutang</div>
                    </div>
                    <div class="col-md-3 col-6 mb-3">
                        <div class="h5 fw-bold text-success">
                            {{ number_format($marginLaba, 1) }}%
                        </div>
                        <div class="small text-muted">Margin Laba</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Inisialisasi Chart
    let salesProfitChart, customerTypeChart;
    
    $(document).ready(function() {
        initSalesProfitChart();
        initCustomerTypeChart();
    });
    
    function initSalesProfitChart() {
        const ctx = document.getElementById('salesProfitChart').getContext('2d');
        
        const labels = @json($salesProfitChartData['labels'] ?? []);
        const salesData = @json($salesProfitChartData['sales'] ?? []);
        const profitData = @json($salesProfitChartData['profit'] ?? []);
        
        // Jika tidak ada data, beri data dummy
        if (labels.length === 0) {
            labels.push('No Data');
            salesData.push(0);
            profitData.push(0);
        }
        
        salesProfitChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Penjualan (Rp)',
                        data: salesData,
                        borderColor: '#4e73df',
                        backgroundColor: 'rgba(78, 115, 223, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        pointBackgroundColor: '#4e73df',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        yAxisID: 'y'
                    },
                    {
                        label: 'Laba Kotor (Rp)',
                        data: profitData,
                        borderColor: '#1cc88a',
                        backgroundColor: 'rgba(28, 200, 138, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#1cc88a',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        yAxisID: 'y'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            drawBorder: false
                        },
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value / 1000000).toFixed(1) + 'Jt';
                                } else if (value >= 1000) {
                                    return 'Rp ' + (value / 1000).toFixed(0) + 'Rb';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'nearest'
                }
            }
        });
    }
    
    function initCustomerTypeChart() {
        const ctx = document.getElementById('customerTypeChart').getContext('2d');
        
        const labels = @json($customerTypeData['labels'] ?? ['Retail', 'Reseller', 'Grosir']);
        const data = @json($customerTypeData['data'] ?? [0, 0, 0]);
        const colors = ['#4e73df', '#1cc88a', '#f6c23e'];
        
        customerTypeChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 1,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const label = context.label;
                                const value = context.raw;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((value / total) * 100);
                                return `${label}: Rp ${value.toLocaleString('id-ID')} (${percentage}%)`;
                            }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    }
    
    function printDashboard() {
        window.print();
    }
    
    function exportDashboard() {
        const startDate = "{{ $startDate }}";
        const endDate = "{{ $endDate }}";
        
        // Simulasi export
        Swal.fire({
            title: 'Export Dashboard',
            text: 'Sedang menyiapkan data untuk export...',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Export ke Excel',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke export atau buka dalam tab baru
                const url = "{{ route('laporan.export') }}?type=dashboard&start_date=" + startDate + "&end_date=" + endDate;
                window.open(url, '_blank');
            }
        });
    }
</script>
@endpush