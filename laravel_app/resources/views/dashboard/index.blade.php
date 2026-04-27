@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <h1 class="h3 page-title">Dashboard</h1>
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}! Sistem Informasi Akuntansi Penjualan Buah.</p>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-primary h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Penjualan Hari Ini</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            Rp {{ number_format($total_penjualan_hari_ini, 0, ',', '.') }}
                        </div>
                        <div class="mt-2 text-xs">
                            {{ $total_transaksi_hari_ini }} transaksi
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-shopping-cart stat-icon text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-success h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Pelanggan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $total_pelanggan }}
                        </div>
                        <div class="mt-2 text-xs">
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users stat-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-warning h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Stok Minimum</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $produk_stok_minimum }} produk
                        </div>
                        <div class="mt-2 text-xs">
                            {{ $produk_habis }} produk habis
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-exclamation-triangle stat-icon text-warning"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card border-left-info h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Akses Cepat</div>
                        <div class="mt-3">
                            <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm me-1">
                                <i class="fas fa-cash-register me-1"></i> Kasir
                            </a>
                            <a href="{{ route('produk.create') }}" class="btn btn-success btn-sm">
                                <i class="fas fa-plus me-1"></i> Produk
                            </a>
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bolt stat-icon text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik dan Tabel -->
<div class="row">
    <!-- Grafik Penjualan -->
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Grafik Penjualan 7 Hari Terakhir
                </h6>
            </div>
            <div class="card-body">
                <canvas id="penjualanChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Produk Terlaris -->
    <div class="col-xl-4 col-lg-5 mb-4">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-star me-2"></i>Produk Terlaris 30 Hari
                </h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Terjual</th>
                                <th>Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($produk_terlaris as $produk)
                            <tr>
                                <td>{{ $produk->nama_produk }}</td>
                                <td>{{ $produk->total_terjual }} kg</td>
                                <td>Rp {{ number_format($produk->total_pendapatan, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaksi Terbaru -->
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-history me-2"></i>Transaksi Terbaru
                </h6>
                <a href="{{ route('penjualan.index') }}" class="btn btn-sm btn-primary">
                    Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Kasir</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualan_terbaru as $penjualan)
                            <tr>
                                <td>
                                    <a href="{{ route('penjualan.show', $penjualan->id) }}">
                                        {{ $penjualan->kode_transaksi }}
                                    </a>
                                </td>
                                <td>{{ $penjualan->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                <td>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge badge-status badge-{{ $penjualan->status }}">
                                        {{ ucfirst($penjualan->status) }}
                                    </span>
                                </td>
                                <td>{{ $penjualan->user->name }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Grafik Penjualan
    var ctx = document.getElementById('penjualanChart').getContext('2d');
    var dates = {!! json_encode(array_keys($grafik_penjualan->toArray())) !!};
    var totals = {!! json_encode(array_values($grafik_penjualan->toArray())) !!};
    
    // Format tanggal
    var formattedDates = dates.map(date => {
        var d = new Date(date);
        return d.toLocaleDateString('id-ID', { weekday: 'short', day: 'numeric' });
    });
    
    var chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: formattedDates,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: totals,
                borderColor: '#3498db',
                backgroundColor: 'rgba(52, 152, 219, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection