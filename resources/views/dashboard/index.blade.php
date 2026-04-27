@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <p class="text-muted">Selamat datang, {{ auth()->user()->name }}! Sistem Informasi Akuntansi Penjualan Buah.</p>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-xl-4 col-md-6 mb-4">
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
    
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card stat-card border-left-success h-100">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Pelanggan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $total_pelanggan }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users stat-icon text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-xl-4 col-md-6 mb-4">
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
</div>

<!-- Grafik dan Tabel -->
<div class="row">
    <!-- Grafik Penjualan 30 Hari -->
    <div class="col-xl-8 col-lg-7 mb-4">
        <div class="table-container">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Grafik Penjualan 30 Hari Terakhir
                </h6>
                <div class="btn-group btn-group-sm" role="group">
                    <button type="button" class="btn btn-outline-primary active" id="btnHarian">
                        Harian
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="btnMingguan">
                        Mingguan
                    </button>
                </div>
            </div>
            <div class="card-body">
                <canvas id="penjualanChart" height="250"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Produk Terlaris 30 Hari -->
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
                                    <span class="badge badge-status badge-{{ $penjualan->status }} text-dark">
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
    // Data grafik
    var dates = {!! json_encode(array_keys($grafik_penjualan->toArray())) !!};
    var totals = {!! json_encode(array_values($grafik_penjualan->toArray())) !!};
    
    // Format tanggal untuk tampilan harian
    var formatTanggalHarian = function(dateStr) {
        var d = new Date(dateStr);
        return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
    };
    
    // Group data per minggu
    var weeklyData = {};
    var weeklyLabels = [];
    dates.forEach((date, index) => {
        var d = new Date(date);
        var weekStart = new Date(d);
        weekStart.setDate(d.getDate() - d.getDay()); // Mulai minggu dari hari Minggu
        
        var weekKey = weekStart.toISOString().split('T')[0];
        var weekLabel = weekStart.toLocaleDateString('id-ID', { day: 'numeric', month: 'short' }) + 
                       ' - ' + 
                       new Date(weekStart.getTime() + 6*24*60*60*1000).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });
        
        if (!weeklyData[weekKey]) {
            weeklyData[weekKey] = {
                label: weekLabel,
                total: 0
            };
            weeklyLabels.push(weekLabel);
        }
        weeklyData[weekKey].total += totals[index];
    });
    
    var weeklyTotals = Object.values(weeklyData).map(item => item.total);
    
    // Inisialisasi chart
    var ctx = document.getElementById('penjualanChart').getContext('2d');
    var chart;
    
    function initChart(type = 'daily') {
        if (chart) {
            chart.destroy();
        }
        
        var labels, data, maxTicks;
        
        if (type === 'daily') {
            labels = dates.map(formatTanggalHarian);
            data = totals;
            maxTicks = 15; // Max 15 label untuk harian
        } else {
            labels = weeklyLabels;
            data = weeklyTotals;
            maxTicks = 5; // Max 5 label untuk mingguan
        }
        
        chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: data,
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: '#3498db',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        ticks: {
                            maxTicksLimit: maxTicks,
                            autoSkip: true
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' + (value/1000000).toFixed(1) + ' jt';
                                }
                                return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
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
    
    // Inisialisasi dengan data harian
    initChart('daily');
    
    // Toggle antara harian dan mingguan
    document.getElementById('btnHarian').addEventListener('click', function() {
        document.getElementById('btnHarian').classList.add('active');
        document.getElementById('btnMingguan').classList.remove('active');
        initChart('daily');
    });
    
    document.getElementById('btnMingguan').addEventListener('click', function() {
        document.getElementById('btnMingguan').classList.add('active');
        document.getElementById('btnHarian').classList.remove('active');
        initChart('weekly');
    });
</script>

<style>
.btn-outline-primary.active {
    background-color: #3498db;
    border-color: #3498db;
    color: white;
}

.btn-outline-primary {
    color: #3498db;
    border-color: #3498db;
}

.btn-outline-primary:hover {
    background-color: #3498db;
    border-color: #3498db;
    color: white;
}

.badge-status.badge-[nama-status] {
    background-color: rgba([R], [G], [B], 0.2);
    border: 1px solid rgba([R], [G], [B], 0.3);
}

.stat-card {
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    font-size: 2.5rem;
    opacity: 0.7;
}
</style>
@endpush
@endsection