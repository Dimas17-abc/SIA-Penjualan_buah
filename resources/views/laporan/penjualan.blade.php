@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Laporan Penjualan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('laporan.penjualan') }}">Laporan</a></li>
    <li class="breadcrumb-item active">Penjualan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-chart-line text-primary me-2"></i>Laporan Penjualan
                        </h5>
                        <p class="text-muted small mb-0">Analisis dan statistik penjualan</p>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 w-100 w-md-auto">
                        <!-- Periode Filter -->
                        <div class="d-flex gap-2">
                            <div style="min-width: 150px;">
                                <input type="date" class="form-control form-control-sm" id="startDate" 
                                       value="{{ date('Y-m-01') }}">
                            </div>
                            <div class="align-self-center">s/d</div>
                            <div style="min-width: 150px;">
                                <input type="date" class="form-control form-control-sm" id="endDate" 
                                       value="{{ date('Y-m-d') }}">
                            </div>
                        </div>

                        <!-- Filter Status -->
                        <div style="min-width: 150px;">
                            <select class="form-select form-select-sm" id="statusFilter">
                                <option value="">Semua Status</option>
                                <option value="lunas">Lunas</option>
                                <option value="piutang">Piutang</option>
                            </select>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <button class="btn btn-primary btn-sm" onclick="loadReport()">
                                <i class="fas fa-filter me-1"></i>Filter
                            </button>
                            <button class="btn btn-success btn-sm" onclick="exportReport()">
                                <i class="fas fa-file-excel me-1"></i>Export
                            </button>
                            <button class="btn btn-secondary btn-sm" onclick="printReport()">
                                <i class="fas fa-print me-1"></i>Print
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border-start-primary h-100">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="small text-muted fw-semibold">Total Penjualan</div>
                                        <div class="h5 fw-bold mb-0" id="totalPenjualan">0</div>
                                        <div class="small text-muted" id="totalTransaksi">0 transaksi</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-shopping-cart text-primary fa-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border-start-success h-100">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="small text-muted fw-semibold">Rata-rata/Transaksi</div>
                                        <div class="h5 fw-bold mb-0" id="avgTransaction">0</div>
                                        <div class="small text-muted">per transaksi</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-success bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-chart-bar text-success fa-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border-start-info h-100">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="small text-muted fw-semibold">Piutang</div>
                                        <div class="h5 fw-bold mb-0" id="totalPiutang">0</div>
                                        <div class="small text-muted" id="piutangCount">0 transaksi</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-info bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-file-invoice-dollar text-info fa-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 col-6 mb-3">
                        <div class="card border-start-warning h-100">
                            <div class="card-body py-3">
                                <div class="d-flex align-items-center">
                                    <div class="flex-grow-1">
                                        <div class="small text-muted fw-semibold">Pelanggan Aktif</div>
                                        <div class="h5 fw-bold mb-0" id="activeCustomers">0</div>
                                        <div class="small text-muted">pelanggan</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-users text-warning fa-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart Area -->
                <div class="row mb-4">
                    <div class="col-md-8 mb-3">
                        <div class="card border h-100">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fas fa-chart-area me-2"></i>Grafik Penjualan Harian
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="salesChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card border h-100">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fas fa-chart-pie me-2"></i>Kategori Penjualan
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="categoryChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-semibold">
                            <i class="fas fa-table me-2"></i>Detail Transaksi Penjualan
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="salesTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">No.</th>
                                        <th>Tanggal</th>
                                        <th>No. Invoice</th>
                                        <th>Pelanggan</th>
                                        <th class="text-end">Total</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Data akan diisi via JavaScript -->
                                    <tr id="loadingRow">
                                        <td colspan="7" class="text-center py-5">
                                            <div class="spinner-border text-primary" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <p class="mt-2 text-muted">Memuat data...</p>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card.border-start-primary { border-left-color: #4e73df !important; }
    .card.border-start-success { border-left-color: #1cc88a !important; }
    .card.border-start-info { border-left-color: #36b9cc !important; }
    .card.border-start-warning { border-left-color: #f6c23e !important; }
    
    .card.border {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column !important;
            align-items: stretch !important;
        }
        
        .card-header .d-flex > div {
            width: 100%;
        }
        
        .card-header .d-flex .d-flex {
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .d-flex.gap-2 {
            flex-wrap: wrap;
        }
        
        .d-flex.gap-2 > div {
            flex: 1;
            min-width: 100%;
        }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let salesChartInstance = null;
    let categoryChartInstance = null;
    
    $(document).ready(function() {
        loadReport();
        
        // Set default date ranges
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        
        $('#startDate').val(formatDate(firstDay));
        $('#endDate').val(formatDate(today));
    });
    
    function formatDate(date) {
        return date.toISOString().split('T')[0];
    }
    
    function loadReport() {
        const startDate = $('#startDate').val();
        const endDate = $('#endDate').val();
        const status = $('#statusFilter').val();
        
        showLoading();
        
        // Simulasi data (dalam implementasi nyata, ini akan dari API)
        setTimeout(() => {
            updateSummary();
            updateCharts();
            updateTable();
            hideLoading();
        }, 1000);
    }
    
    function updateSummary() {
        // Contoh data statistik
        $('#totalPenjualan').text('Rp 15.250.000');
        $('#totalTransaksi').text('42 transaksi');
        $('#avgTransaction').text('Rp 363.095');
        $('#totalPiutang').text('Rp 3.500.000');
        $('#piutangCount').text('5 transaksi');
        $('#activeCustomers').text('18');
    }
    
    function updateCharts() {
        const salesCtx = document.getElementById('salesChart').getContext('2d');
        const categoryCtx = document.getElementById('categoryChart').getContext('2d');
        
        // Destroy existing charts
        if (salesChartInstance) salesChartInstance.destroy();
        if (categoryChartInstance) categoryChartInstance.destroy();
        
        // Sales Chart
        salesChartInstance = new Chart(salesCtx, {
            type: 'line',
            data: {
                labels: ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12', '13', '14', '15'],
                datasets: [{
                    label: 'Penjualan (Rp)',
                    data: [1200000, 1900000, 1500000, 2500000, 2200000, 3000000, 
                           2800000, 3500000, 3000000, 4000000, 3800000, 4500000,
                           4200000, 5000000, 4800000],
                    borderColor: '#4e73df',
                    backgroundColor: 'rgba(78, 115, 223, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
        
        // Category Chart
        categoryChartInstance = new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: ['Buah Tropis', 'Buah Impor', 'Buah Lokal', 'Buah Kering'],
                datasets: [{
                    data: [40, 25, 20, 15],
                    backgroundColor: [
                        '#4e73df',
                        '#1cc88a',
                        '#36b9cc',
                        '#f6c23e'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.parsed + '%';
                            }
                        }
                    }
                }
            }
        });
    }
    
    function updateTable() {
        const tableBody = $('#salesTable tbody');
        tableBody.empty();
        
        // Contoh data
        const sampleData = [
            { date: '2024-01-15', invoice: 'INV-2024-001', customer: 'Toko Buah Segar', total: 1500000, status: 'lunas' },
            { date: '2024-01-15', invoice: 'INV-2024-002', customer: 'Restoran Sari Rasa', total: 2500000, status: 'piutang' },
            { date: '2024-01-14', invoice: 'INV-2024-003', customer: 'Pelanggan Retail', total: 450000, status: 'lunas' },
            { date: '2024-01-14', invoice: 'INV-2024-004', customer: 'Toko Buah Sehat', total: 3200000, status: 'lunas' },
            { date: '2024-01-13', invoice: 'INV-2024-005', customer: 'Cafe Buah Segar', total: 1800000, status: 'piutang' }
        ];
        
        sampleData.forEach((item, index) => {
            const statusBadge = item.status === 'lunas' 
                ? '<span class="badge bg-success">Lunas</span>'
                : '<span class="badge bg-warning text-dark">Piutang</span>';
            
            const row = `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td>${item.date}</td>
                    <td>${item.invoice}</td>
                    <td>${item.customer}</td>
                    <td class="text-end fw-semibold">Rp ${item.total.toLocaleString('id-ID')}</td>
                    <td class="text-center">${statusBadge}</td>
                    <td class="text-end pe-3">
                        <a href="#" class="btn btn-sm btn-outline-info">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            `;
            tableBody.append(row);
        });
    }
    
    function showLoading() {
        $('#loadingRow').show();
    }
    
    function hideLoading() {
        $('#loadingRow').hide();
    }
    
    function exportReport() {
        // Implementasi export ke Excel
        alert('Fitur export akan diimplementasikan');
    }
    
    function printReport() {
        window.print();
    }
</script>
@endpush
@endsection