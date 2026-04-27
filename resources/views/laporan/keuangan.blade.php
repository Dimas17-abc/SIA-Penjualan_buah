@extends('layouts.app')

@section('title', 'Laporan Keuangan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-pie me-2"></i>Laporan Keuangan
                </h6>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Periode Awal</label>
                                <input type="date" name="start_date" 
                                       class="form-control" 
                                       value="{{ $startDate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Periode Akhir</label>
                                <input type="date" name="end_date" 
                                       class="form-control" 
                                       value="{{ $endDate }}">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-filter me-1"></i>Filter
                                </button>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <a href="{{ route('laporan.keuangan') }}" class="btn btn-secondary w-100">
                                    <i class="fas fa-redo me-1"></i>Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Ringkasan Keuangan -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="card stat-card border-left-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">Pendapatan</div>
                                        <div class="h4 mb-0">
                                            Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}
                                        </div>
                                        <div class="mt-2">
                                            <span class="badge bg-success">
                                                {{ number_format($ringkasan['margin_laba'], 1) }}% Margin
                                            </span>
                                        </div>
                                    </div>
                                    <div class="text-success">
                                        <i class="fas fa-money-bill-wave fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card border-left-danger">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">HPP</div>
                                        <div class="h4 mb-0">
                                            Rp {{ number_format($ringkasan['hpp'], 0, ',', '.') }}
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                {{ $ringkasan['pendapatan'] > 0 ? number_format(($ringkasan['hpp'] / $ringkasan['pendapatan']) * 100, 1) : 0 }}% dari pendapatan
                                            </small>
                                        </div>
                                    </div>
                                    <div class="text-danger">
                                        <i class="fas fa-calculator fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card stat-card border-left-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">Laba Kotor</div>
                                        <div class="h4 mb-0">
                                            Rp {{ number_format($ringkasan['laba_kotor'], 0, ',', '.') }}
                                        </div>
                                        <div class="mt-2">
                                            @if($ringkasan['laba_kotor'] > 0)
                                            <span class="badge bg-success">Untung</span>
                                            @else
                                            <span class="badge bg-danger">Rugi</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-chart-line fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Keuangan -->
                <div class="row">
                    <div class="col-md-8">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold">Rincian Keuangan</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td width="60%">Pendapatan Penjualan</td>
                                        <td class="text-end">Rp {{ number_format($ringkasan['pendapatan'], 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Harga Pokok Penjualan (HPP)</td>
                                        <td class="text-end">(Rp {{ number_format($ringkasan['hpp'], 0, ',', '.') }})</td>
                                    </tr>
                                    <tr class="table-active">
                                        <td><strong>Laba Kotor</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($ringkasan['laba_kotor'], 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Diskon yang Diberikan</td>
                                        <td class="text-end">(Rp {{ number_format($ringkasan['diskon'], 0, ',', '.') }})</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><hr></td>
                                    </tr>
                                    <tr>
                                        <td><strong>Piutang Awal Periode</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($ringkasan['piutang_awal'], 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Piutang Bertambah</td>
                                        <td class="text-end">Rp {{ number_format($ringkasan['piutang_bertambah'], 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td>Piutang Dibayar</td>
                                        <td class="text-end">(Rp {{ number_format($ringkasan['piutang_dibayar'], 0, ',', '.') }})</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <td><strong>Piutang Akhir Periode</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($ringkasan['piutang_akhir'], 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="m-0 font-weight-bold">Analisis</h6>
                            </div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Margin Laba</span>
                                        <span>{{ number_format($ringkasan['margin_laba'], 1) }}%</span>
                                    </div>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-success" 
                                             style="width: {{ min($ringkasan['margin_laba'], 100) }}%"></div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between mb-1">
                                        <span>Rasio HPP</span>
                                        <span>{{ $ringkasan['pendapatan'] > 0 ? number_format(($ringkasan['hpp'] / $ringkasan['pendapatan']) * 100, 1) : 0 }}%</span>
                                    </div>
                                    <div class="progress" style="height: 10px;">
                                        <div class="progress-bar bg-danger" 
                                             style="width: {{ $ringkasan['pendapatan'] > 0 ? min(($ringkasan['hpp'] / $ringkasan['pendapatan']) * 100, 100) : 0 }}%"></div>
                                    </div>
                                </div>
                                
                                <div class="mt-4">
                                    <div class="alert alert-info">
                                        <i class="fas fa-lightbulb me-2"></i>
                                        <small>
                                            @if($ringkasan['laba_kotor'] > 0)
                                            <strong>Profitabel:</strong> Bisnis menghasilkan laba sebesar 
                                            {{ number_format($ringkasan['margin_laba'], 1) }}% dari pendapatan.
                                            @else
                                            <strong>Perhatian:</strong> Bisnis mengalami kerugian pada periode ini.
                                            @endif
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Grafik -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold">Grafik Penjualan</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart" height="100"></canvas>
                    </div>
                </div>

                <!-- Tombol Action -->
                <div class="d-flex justify-content-between">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                    <div>
                        <button type="button" class="btn btn-primary" onclick="printReport()">
                            <i class="fas fa-print me-1"></i>Print Laporan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Penjualan
    const salesChart = document.getElementById('salesChart').getContext('2d');
    const chartData = @json($grafikPenjualan);
    
    const labels = chartData.map(item => item.label);
    const values = chartData.map(item => item.value);
    
    new Chart(salesChart, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Penjualan (Rp)',
                data: values,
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
                    display: true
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
    
    function printReport() {
        window.print();
    }
</script>

<style>
    @media print {
        .sidebar, .navbar, .btn, .d-print-none {
            display: none !important;
        }
        .main-content {
            margin-left: 0 !important;
        }
        .card {
            border: 1px solid #ddd !important;
            page-break-inside: avoid;
        }
    }
    
    .progress {
        border-radius: 5px;
    }
    
    .progress-bar {
        border-radius: 5px;
    }
</style>
@endpush
@endsection