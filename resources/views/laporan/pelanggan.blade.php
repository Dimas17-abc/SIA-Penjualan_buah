@extends('layouts.app')

@section('title', 'Laporan Pelanggan')
@section('page-title', 'Laporan')
@section('page-subtitle', 'Laporan Pelanggan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('laporan.dashboard') }}">Laporan</a></li>
    <li class="breadcrumb-item active">Pelanggan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-users text-primary me-2"></i>Laporan Pelanggan
                        </h5>
                        <p class="text-muted small mb-0">
                            Periode: {{ date('d/m/Y', strtotime($startDate)) }} - {{ date('d/m/Y', strtotime($endDate)) }}
                        </p>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 w-100 w-md-auto">
                        <!-- Filter Form -->
                        <form method="GET" action="{{ route('laporan.pelanggan') }}" id="filterForm" class="d-flex flex-wrap gap-2">
                            <!-- Filter Tipe -->
                            <div style="min-width: 150px;">
                                <select class="form-select form-select-sm" name="type" onchange="this.form.submit()">
                                    <option value="">Semua Tipe</option>
                                    <option value="retail" {{ request('type') == 'retail' ? 'selected' : '' }}>Retail</option>
                                    <option value="reseller" {{ request('type') == 'reseller' ? 'selected' : '' }}>Reseller</option>
                                    <option value="grosir" {{ request('type') == 'grosir' ? 'selected' : '' }}>Grosir</option>
                                </select>
                            </div>

                            <!-- Filter Piutang -->
                            <div style="min-width: 150px;">
                                <select class="form-select form-select-sm" name="debt" onchange="this.form.submit()">
                                    <option value="">Semua Status</option>
                                    <option value="yes" {{ request('debt') == 'yes' ? 'selected' : '' }}>Ada Piutang</option>
                                    <option value="no" {{ request('debt') == 'no' ? 'selected' : '' }}>Lunas</option>
                                </select>
                            </div>

                            <!-- Periode -->
                            <div class="d-flex gap-2">
                                <input type="date" name="start_date" class="form-control form-control-sm" 
                                       value="{{ $startDate }}" onchange="this.form.submit()" style="width: 150px;">
                                <span class="align-self-center">s/d</span>
                                <input type="date" name="end_date" class="form-control form-control-sm" 
                                       value="{{ $endDate }}" onchange="this.form.submit()" style="width: 150px;">
                            </div>
                        </form>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <button class="btn btn-success btn-sm" onclick="exportReport()">
                                <i class="fas fa-file-excel me-1"></i>Export
                            </button>
                            <button class="btn btn-secondary btn-sm" onclick="printReport()">
                                <i class="fas fa-print me-1"></i>Print
                            </button>
                            <a href="{{ route('laporan.pelanggan') }}" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-redo me-1"></i>Reset
                            </a>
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
                                        <div class="small text-muted fw-semibold">Total Pelanggan</div>
                                        <div class="h5 fw-bold mb-0">{{ $totalCustomers }}</div>
                                        <div class="small text-muted">
                                            {{ $customerBreakdown['retail'] ?? 0 }} Retail, 
                                            {{ $customerBreakdown['reseller'] ?? 0 }} Reseller, 
                                            {{ $customerBreakdown['grosir'] ?? 0 }} Grosir
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-users text-primary fa-lg"></i>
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
                                        <div class="small text-muted fw-semibold">Total Transaksi</div>
                                        <div class="h5 fw-bold mb-0">{{ $totalTransactions }}</div>
                                        <div class="small text-muted">transaksi berhasil</div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-success bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-shopping-cart text-success fa-lg"></i>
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
                                        <div class="small text-muted fw-semibold">Total Piutang</div>
                                        <div class="h5 fw-bold mb-0">Rp {{ number_format($totalDebt, 0, ',', '.') }}</div>
                                        <div class="small text-muted">{{ $debtCustomers }} pelanggan</div>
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
                                        <div class="small text-muted fw-semibold">Pelanggan Terbaik</div>
                                        <div class="h5 fw-bold mb-0">{{ $topCustomer->nama_pelanggan ?? '-' }}</div>
                                        <div class="small text-muted">
                                            Rp {{ number_format($topCustomer->total_belanja ?? 0, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 ms-2">
                                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                                            <i class="fas fa-crown text-warning fa-lg"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chart Area -->
                <div class="row mb-4">
                    <div class="col-md-6 mb-3">
                        <div class="card border h-100">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fas fa-chart-pie me-2"></i>Distribusi Tipe Pelanggan
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="customerTypeChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6 mb-3">
                        <div class="card border h-100">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-semibold">
                                    <i class="fas fa-chart-bar me-2"></i>Top 5 Pelanggan
                                </h6>
                            </div>
                            <div class="card-body">
                                <canvas id="topCustomersChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="card border">
                    <div class="card-header bg-light py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-semibold">
                                <i class="fas fa-table me-2"></i>Detail Pelanggan
                                <span class="badge bg-primary ms-2">{{ $pelanggans->total() }} data</span>
                            </h6>
                            <div class="small text-muted">
                                Menampilkan {{ $pelanggans->firstItem() ?? 0 }} - {{ $pelanggans->lastItem() ?? 0 }} dari {{ $pelanggans->total() }} pelanggan
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">No.</th>
                                        <th>Kode</th>
                                        <th>Nama Pelanggan</th>
                                        <th class="text-center">Tipe</th>
                                        <th class="text-center">Total Transaksi</th>
                                        <th class="text-end">Total Belanja</th>
                                        <th class="text-end">Piutang</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-3">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($pelanggans as $index => $pelanggan)
                                    <tr>
                                        <td class="ps-3">{{ $pelanggans->firstItem() + $index }}</td>
                                        <td><span class="badge bg-dark">{{ $pelanggan->kode_pelanggan }}</span></td>
                                        <td>
                                            <div class="fw-semibold">{{ $pelanggan->nama_pelanggan }}</div>
                                            @if($pelanggan->telepon)
                                            <small class="text-muted">{{ $pelanggan->telepon }}</small>
                                            @endif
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
                                            <span class="badge bg-info">{{ $pelanggan->total_transaksi ?? 0 }}</span>
                                        </td>
                                        <td class="text-end fw-semibold">
                                            Rp {{ number_format($pelanggan->total_belanja ?? 0, 0, ',', '.') }}
                                        </td>
                                        <td class="text-end {{ $pelanggan->saldo_piutang > 0 ? 'text-warning fw-bold' : 'text-success' }}">
                                            Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            @if($pelanggan->saldo_piutang > 0)
                                            <span class="badge bg-warning text-dark">Ada Piutang</span>
                                            @else
                                            <span class="badge bg-success">Lunas</span>
                                            @endif
                                        </td>
                                        <td class="text-end pe-3">
                                            <a href="{{ route('pelanggan.show', $pelanggan) }}" 
                                               class="btn btn-sm btn-outline-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-5">
                                            <div class="text-muted">
                                                <i class="fas fa-users fa-3x mb-3 opacity-25"></i>
                                                <h5>Tidak ada data pelanggan</h5>
                                                <p>Belum ada pelanggan dalam periode yang dipilih</p>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        @if($pelanggans->hasPages())
                        <div class="card-footer bg-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted small">
                                    Menampilkan {{ $pelanggans->firstItem() }} - {{ $pelanggans->lastItem() }} dari {{ $pelanggans->total() }} pelanggan
                                </div>
                                <div>
                                    {{ $pelanggans->appends(request()->query())->links('vendor.pagination.bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                        @endif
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
    let customerTypeChartInstance = null;
    let topCustomersChartInstance = null;
    
    $(document).ready(function() {
        initCharts();
    });
    
    function initCharts() {
        const customerTypeCtx = document.getElementById('customerTypeChart').getContext('2d');
        const topCustomersCtx = document.getElementById('topCustomersChart').getContext('2d');
        
        // Destroy existing charts
        if (customerTypeChartInstance) customerTypeChartInstance.destroy();
        if (topCustomersChartInstance) topCustomersChartInstance.destroy();
        
        // Customer Type Chart - Menggunakan data dari controller
        customerTypeChartInstance = new Chart(customerTypeCtx, {
            type: 'doughnut',
            data: {
                labels: @json($customerTypeData['labels']),
                datasets: [{
                    data: @json($customerTypeData['data']),
                    backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e'],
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
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = Math.round((context.parsed / total) * 100);
                                return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                            }
                        }
                    }
                }
            }
        });
        
        // Top Customers Chart - Menggunakan data dari controller
        topCustomersChartInstance = new Chart(topCustomersCtx, {
            type: 'bar',
            data: {
                labels: @json($topCustomersData['labels']),
                datasets: [{
                    label: 'Total Belanja (Rp)',
                    data: @json($topCustomersData['data']),
                    backgroundColor: '#36b9cc',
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
    }
    
    function exportReport() {
        // Implementasi export ke Excel
        const startDate = "{{ $startDate }}";
        const endDate = "{{ $endDate }}";
        
        Swal.fire({
            title: 'Export Laporan',
            text: 'Sedang menyiapkan data untuk export...',
            icon: 'info',
            showCancelButton: true,
            confirmButtonText: 'Export ke Excel',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Redirect ke export atau buka dalam tab baru
                const url = "{{ route('laporan.export') }}?type=pelanggan&start_date=" + startDate + "&end_date=" + endDate;
                window.open(url, '_blank');
            }
        });
    }
    
    function printReport() {
        window.print();
    }
</script>
@endpush
@endsection