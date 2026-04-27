@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>Laporan Penjualan
                </h6>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Awal</label>
                                <input type="date" name="start_date" 
                                       class="form-control" 
                                       value="{{ $startDate }}">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Akhir</label>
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
                                <a href="{{ route('laporan.penjualan') }}" class="btn btn-secondary w-100">
                                    <i class="fas fa-redo me-1"></i>Reset
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Ringkasan -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="card stat-card border-left-primary">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">Total Penjualan</div>
                                        <div class="h4 mb-0">
                                            Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div class="text-primary">
                                        <i class="fas fa-shopping-cart fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card border-left-success">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">Total Transaksi</div>
                                        <div class="h4 mb-0">{{ $totalTransaksi }}</div>
                                    </div>
                                    <div class="text-success">
                                        <i class="fas fa-receipt fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card border-left-info">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">Total Item</div>
                                        <div class="h4 mb-0">{{ $totalItem }}</div>
                                    </div>
                                    <div class="text-info">
                                        <i class="fas fa-box fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card stat-card border-left-warning">
                            <div class="card-body">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <div class="text-muted small">Periode</div>
                                        <div class="h6 mb-0">
                                            {{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - 
                                            {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
                                        </div>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-calendar fa-2x"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tabel Penjualan -->
                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>No. Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Kasir</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($penjualans as $penjualan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $penjualan->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('penjualan.show', $penjualan->id) }}" class="text-primary">
                                        {{ $penjualan->kode_transaksi }}
                                    </a>
                                </td>
                                <td>{{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                <td>{{ $penjualan->user->name }}</td>
                                <td>{{ $penjualan->details->sum('jumlah') }}</td>
                                <td>
                                    <strong>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    <span class="badge badge-status badge-{{ $penjualan->status }}">
                                        {{ ucfirst($penjualan->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-active">
                                <td colspan="6" class="text-end"><strong>TOTAL</strong></td>
                                <td colspan="2">
                                    <strong class="text-primary">
                                        Rp {{ number_format($totalPenjualan, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Tombol Export -->
                <div class="mt-4 d-flex justify-content-between">
                    <div>
                        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Dashboard
                        </a>
                    </div>
                    <div>
                        <button type="button" class="btn btn-success" onclick="exportToExcel()">
                            <i class="fas fa-file-excel me-1"></i>Export Excel
                        </button>
                        <button type="button" class="btn btn-danger" onclick="exportToPDF()">
                            <i class="fas fa-file-pdf me-1"></i>Export PDF
                        </button>
                        <!-- <button type="button" class="btn btn-primary" onclick="printReport()">
                            <i class="fas fa-print me-1"></i>Print
                        </button> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function printReport() {
        window.print();
    }
    
    function exportToExcel() {
        // Implementasi export ke Excel
        alert('Fitur export Excel akan segera tersedia');
    }
    
    function exportToPDF() {
        // Implementasi export ke PDF
        alert('Fitur export PDF akan segera tersedia');
    }
    
    $(document).ready(function() {
        $('.data-table').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ],
            order: [[1, 'desc']],
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            }
        });
    });
</script>

<style>
    @media print {
        .sidebar, .navbar, .card-header .btn, .d-print-none {
            display: none !important;
        }
        .main-content {
            margin-left: 0 !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush
@endsection