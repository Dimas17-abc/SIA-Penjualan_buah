@extends('layouts.app')

@section('title', 'Laporan Produk')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Laporan Produk')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('laporan.produk') }}">Laporan</a></li>
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-boxes text-primary me-2"></i>Laporan Produk
                        </h5>
                        <p class="text-muted small mb-0">Analisis performa dan stok produk</p>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 w-100 w-md-auto">
                        <!-- Filter Kategori -->
                        <div style="min-width: 180px;">
                            <select class="form-select form-select-sm" id="categoryFilter">
                                <option value="">Semua Kategori</option>
                                <option value="1">Buah Tropis</option>
                                <option value="2">Buah Impor</option>
                                <option value="3">Buah Lokal</option>
                            </select>
                        </div>

                        <!-- Filter Status Stok -->
                        <div style="min-width: 150px;">
                            <select class="form-select form-select-sm" id="stockFilter">
                                <option value="">Semua Status</option>
                                <option value="low">Stok Rendah</option>
                                <option value="enough">Stok Cukup</option>
                                <option value="full">Stok Penuh</option>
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
                                        <div class="small text-muted fw-semibold">Total Produk</div>
                                        <div class="h5 fw-bold mb-0" id="totalProducts">0</div>
                                        <div class="small text-muted" id="activeProducts">0 aktif</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-box text-primary fa-lg"></i>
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
                                        <div class="small text-muted fw-semibold">Total Nilai Stok</div>
                                        <div class="h5 fw-bold mb-0" id="totalStockValue">0</div>
                                        <div class="small text-muted">berdasarkan harga beli</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-success bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-dollar-sign text-success fa-lg"></i>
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
                                        <div class="small text-muted fw-semibold">Stok Rendah</div>
                                        <div class="h5 fw-bold mb-0" id="lowStockProducts">0</div>
                                        <div class="small text-muted">produk perlu restok</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-info bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-exclamation-triangle text-info fa-lg"></i>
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
                                        <div class="small text-muted fw-semibold">Produk Terlaris</div>
                                        <div class="h5 fw-bold mb-0" id="bestSeller">-</div>
                                        <div class="small text-muted">bulan ini</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-star text-warning fa-lg"></i>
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
                                    <i class="fas fa-chart-bar me-2"></i>Top 10 Produk Terlaris
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="topProductsChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4 mb-3">
                        <div class="card border h-100">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fas fa-chart-pie me-2"></i>Distribusi Stok
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="stockDistributionChart" height="300"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border">
                    <div class="card-header bg-light py-2">
                        <h6 class="mb-0 fw-semibold">
                            <i class="fas fa-table me-2"></i>Detail Stok Produk
                        </h6>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="productsTable">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">No.</th>
                                        <th>Kode</th>
                                        <th>Nama Produk</th>
                                        <th class="text-center">Kategori</th>
                                        <th class="text-center">Stok</th>
                                        <th class="text-center">Min. Stok</th>
                                        <th class="text-end">Harga Beli</th>
                                        <th class="text-end">Harga Jual</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-center pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="loadingRow">
                                    <tr>
                                        <td colspan="10" class="text-center py-5">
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
    
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let topProductsChartInstance = null;
    let stockDistributionChartInstance = null;
    
    $(document).ready(function() {
        loadReport();
    });
    
    function loadReport() {
        showLoading();
        
        // Simulasi loading
        setTimeout(() => {
            updateSummary();
            updateCharts();
            updateTable();
            hideLoading();
        }, 1000);
    }
    
    function updateSummary() {
        $('#totalProducts').text('45');
        $('#activeProducts').text('42 aktif');
        $('#totalStockValue').text('Rp 125.500.000');
        $('#lowStockProducts').text('8');
        $('#bestSeller').text('Apel Malang');
    }
    
    function updateCharts() {
        const topProductsCtx = document.getElementById('topProductsChart').getContext('2d');
        const stockDistributionCtx = document.getElementById('stockDistributionChart').getContext('2d');
        
        // Destroy existing charts
        if (topProductsChartInstance) topProductsChartInstance.destroy();
        if (stockDistributionChartInstance) stockDistributionChartInstance.destroy();
        
        // Top Products Chart
        topProductsChartInstance = new Chart(topProductsCtx, {
            type: 'bar',
            data: {
                labels: ['Apel Malang', 'Mangga', 'Jeruk', 'Pisang', 'Anggur', 'Semangka', 'Melon', 'Salak', 'Durian', 'Rambutan'],
                datasets: [{
                    label: 'Jumlah Terjual',
                    data: [120, 98, 85, 76, 65, 54, 48, 42, 38, 35],
                    backgroundColor: [
                        '#4e73df', '#36b9cc', '#1cc88a', '#f6c23e',
                        '#e74a3b', '#6f42c1', '#fd7e14', '#20c9a6',
                        '#5a5c69', '#858796'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'Terjual: ' + context.parsed.y + ' unit';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'Jumlah Terjual'
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 45
                        }
                    }
                }
            }
        });
        
        // Stock Distribution Chart
        stockDistributionChartInstance = new Chart(stockDistributionCtx, {
            type: 'pie',
            data: {
                labels: ['Stok Aman', 'Stok Menipis', 'Stok Habis'],
                datasets: [{
                    data: [65, 25, 10],
                    backgroundColor: ['#1cc88a', '#f6c23e', '#e74a3b'],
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
        const tableBody = $('#productsTable tbody');
        tableBody.empty();
        
        // Contoh data
        const sampleData = [
            { code: 'APL001', name: 'Apel Malang', category: 'Buah Tropis', stock: 45, minStock: 20, buyPrice: 25000, sellPrice: 35000, status: 'aman' },
            { code: 'MNG001', name: 'Mangga Harum Manis', category: 'Buah Lokal', stock: 12, minStock: 15, buyPrice: 20000, sellPrice: 30000, status: 'rendah' },
            { code: 'APL002', name: 'Apel Fuji Import', category: 'Buah Import', stock: 28, minStock: 10, buyPrice: 45000, sellPrice: 60000, status: 'aman' },
            { code: 'JRK001', name: 'Jeruk Medan', category: 'Buah Lokal', stock: 8, minStock: 15, buyPrice: 15000, sellPrice: 25000, status: 'rendah' },
            { code: 'PIS001', name: 'Pisang Ambon', category: 'Buah Tropis', stock: 35, minStock: 20, buyPrice: 12000, sellPrice: 20000, status: 'aman' }
        ];
        
        sampleData.forEach((item, index) => {
            let statusBadge = '';
            if (item.status === 'aman') {
                statusBadge = '<span class="badge bg-success">Aman</span>';
            } else if (item.status === 'rendah') {
                statusBadge = '<span class="badge bg-warning text-dark">Rendah</span>';
            } else {
                statusBadge = '<span class="badge bg-danger">Habis</span>';
            }
            
            const stockClass = item.stock < item.minStock ? 'text-danger fw-bold' : '';
            
            const row = `
                <tr>
                    <td class="ps-3">${index + 1}</td>
                    <td><span class="badge bg-secondary">${item.code}</span></td>
                    <td>${item.name}</td>
                    <td class="text-center">${item.category}</td>
                    <td class="text-center ${stockClass}">${item.stock}</td>
                    <td class="text-center">${item.minStock}</td>
                    <td class="text-end">Rp ${item.buyPrice.toLocaleString('id-ID')}</td>
                    <td class="text-end">Rp ${item.sellPrice.toLocaleString('id-ID')}</td>
                    <td class="text-center">${statusBadge}</td>
                    <td class="text-center pe-3">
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
</script>
@endpush
@endsection