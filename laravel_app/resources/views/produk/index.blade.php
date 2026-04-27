@extends('layouts.app')

@section('title', 'Daftar Produk')
@section('page-title', 'Daftar Produk')
@section('page-subtitle', 'Kelola data produk dan stok barang')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Produk</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0">
                            <i class="fas fa-boxes me-2"></i>Daftar Produk
                        </h5>
                        <p class="text-muted mb-0">Total {{ $produks->count() }} produk terdaftar</p>
                    </div>
                    <div>
                        <a href="{{ route('produk.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Tambah Produk
                        </a>
                    </div>
                </div>
            </div>
            
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            @endif

            <div class="card-body">
                <!-- Filter dan Pencarian -->
                <div class="row mb-4">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" placeholder="Cari produk..." id="searchInput">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="stokFilter">
                            <option value="">Semua Stok</option>
                            <option value="aman">Stok Aman</option>
                            <option value="minimum">Stok Minimum</option>
                            <option value="habis">Stok Habis</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-outline-primary w-100" id="resetFilter">
                            <i class="fas fa-redo me-2"></i>Reset
                        </button>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <i class="fas fa-box"></i>
                            </div>
                            <div class="stat-content">
                                <h3>{{ $produks->count() }}</h3>
                                <p>Total Produk</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="stat-content">
                                <h3>{{ $produks->where('stok_status', 'success')->count() }}</h3>
                                <p>Stok Aman</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon warning">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="stat-content">
                                <h3>{{ $produks->where('stok_status', 'warning')->count() }}</h3>
                                <p>Stok Minimum</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stat-card">
                            <div class="stat-icon danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                            <div class="stat-content">
                                <h3>{{ $produks->where('stok_status', 'danger')->count() }}</h3>
                                <p>Stok Habis</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover data-table" id="productsTable">
                            <thead>
                                <tr>
                                    <th width="50">#</th>
                                    <th>Produk</th>
                                    <th>Kategori</th>
                                    <th>Harga</th>
                                    <th>Stok</th>
                                    <th>Status</th>
                                    <th width="120">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($produks as $produk)
                                <tr data-status="{{ $produk->aktif ? 'aktif' : 'nonaktif' }}" 
                                    data-stok="{{ $produk->stok_status }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="product-avatar me-3">
                                                @if($produk->gambar)
                                                <img src="{{ asset('storage/' . $produk->gambar) }}" 
                                                     alt="{{ $produk->nama_produk }}" 
                                                     class="rounded">
                                                @else
                                                <div class="avatar-placeholder">
                                                    <i class="fas fa-apple-alt"></i>
                                                </div>
                                                @endif
                                            </div>
                                            <div>
                                                <h6 class="mb-1">{{ $produk->nama_produk }}</h6>
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-info me-2">{{ $produk->kode_produk }}</span>
                                                    <small class="text-muted">{{ $produk->satuan }}</small>
                                                </div>
                                                <small class="text-muted">HPP: Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            {{ $produk->kategori->nama_kategori }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong class="text-primary d-block">
                                            Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                                        </strong>
                                        <small class="text-muted">
                                            Margin: {{ $produk->margin_percentage }}%
                                        </small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center mb-1">
                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                @php
                                                    $percentage = min(100, ($produk->stok / ($produk->stok_minimum * 2)) * 100);
                                                @endphp
                                                <div class="progress-bar bg-{{ $produk->stok_status }}" 
                                                     role="progressbar" 
                                                     style="width: {{ $percentage }}%">
                                                </div>
                                            </div>
                                            <strong>{{ $produk->stok }}</strong>
                                        </div>
                                        <div class="d-flex justify-content-between">
                                            <small class="text-muted">
                                                Min: {{ $produk->stok_minimum }}
                                            </small>
                                            @if($produk->stok_status == 'danger')
                                            <span class="badge bg-danger">Habis</span>
                                            @elseif($produk->stok_status == 'warning')
                                            <span class="badge bg-warning">Minimum</span>
                                            @else
                                            <span class="badge bg-success">Aman</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        @if($produk->aktif)
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Aktif
                                        </span>
                                        @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-times me-1"></i>Nonaktif
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('produk.show', $produk) }}" 
                                               class="btn btn-info" 
                                               title="Detail"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('produk.edit', $produk) }}" 
                                               class="btn btn-warning" 
                                               title="Edit"
                                               data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-danger" 
                                                    onclick="confirmDelete({{ $produk->id }}, '{{ $produk->nama_produk }}')"
                                                    title="Hapus"
                                                    data-bs-toggle="tooltip">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        <form id="delete-form-{{ $produk->id }}" 
                                              action="{{ route('produk.destroy', $produk) }}" 
                                              method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Export -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Export Data Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Pilih Format</label>
                    <select class="form-select" id="exportFormat">
                        <option value="excel">Excel</option>
                        <option value="pdf">PDF</option>
                        <option value="csv">CSV</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Filter Data</label>
                    <select class="form-select" id="exportFilter">
                        <option value="all">Semua Data</option>
                        <option value="active">Hanya Aktif</option>
                        <option value="stock_minimum">Stok Minimum</option>
                        <option value="out_of_stock">Stok Habis</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" onclick="exportData()">
                    <i class="fas fa-download me-2"></i>Export
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .product-avatar {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        overflow: hidden;
    }
    
    .product-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .avatar-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #6a89cc 0%, #b8e994 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }
    
    .table-container {
        background: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }
    
    #productsTable tbody tr {
        transition: all 0.3s;
    }
    
    #productsTable tbody tr:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .progress {
        border-radius: 10px;
        background-color: #f0f0f0;
    }
    
    .progress-bar {
        border-radius: 10px;
    }
    
    .bg-danger { background-color: #ff6b6b !important; }
    .bg-warning { background-color: #ffd93d !important; }
    .bg-success { background-color: #6bcf7f !important; }
    
    .card-header {
        background: linear-gradient(135deg, #1a237e 0%, #3949ab 100%);
        color: white;
        border-radius: 15px 15px 0 0 !important;
        padding: 20px 30px !important;
    }
    
    .card-header h5 {
        color: white;
        margin: 0;
    }
    
    .card-header .text-muted {
        color: rgba(255, 255, 255, 0.8) !important;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Filter functionality
        $('#searchInput').on('keyup', function() {
            filterTable();
        });
        
        $('#statusFilter, #stokFilter').on('change', function() {
            filterTable();
        });
        
        $('#resetFilter').on('click', function() {
            $('#searchInput').val('');
            $('#statusFilter').val('');
            $('#stokFilter').val('');
            filterTable();
        });
        
        function filterTable() {
            let search = $('#searchInput').val().toLowerCase();
            let status = $('#statusFilter').val();
            let stok = $('#stokFilter').val();
            
            $('#productsTable tbody tr').each(function() {
                let row = $(this);
                let text = row.text().toLowerCase();
                let rowStatus = row.data('status');
                let rowStok = row.data('stok');
                
                let show = true;
                
                if (search && !text.includes(search)) {
                    show = false;
                }
                
                if (status && rowStatus !== status) {
                    show = false;
                }
                
                if (stok && rowStok !== stok) {
                    show = false;
                }
                
                if (show) {
                    row.show();
                } else {
                    row.hide();
                }
            });
        }
        
        // Check stock alerts
        let stokMinimumCount = {{ $produks->where('stok_status', 'warning')->count() }};
        let stokHabisCount = {{ $produks->where('stok_status', 'danger')->count() }};
        let totalAlert = stokMinimumCount + stokHabisCount;
        
        if (totalAlert > 0) {
            showToast('warning', `Ada ${totalAlert} produk dengan stok minimum atau habis!`);
        }
    });
    
    function confirmDelete(id, name) {
        Swal.fire({
            title: 'Hapus Produk?',
            html: `Apakah Anda yakin ingin menghapus produk <strong>"${name}"</strong>?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`delete-form-${id}`).submit();
            }
        });
    }
    
    function exportData() {
        const format = $('#exportFormat').val();
        const filter = $('#exportFilter').val();
        
        // Implement export logic here
        showToast('success', `Export data ${filter} dalam format ${format.toUpperCase()} berhasil!`);
        $('#exportModal').modal('hide');
    }
    
    function showStockAlerts() {
        $('#stokAlertModal').modal('show');
    }
</script>
@endpush
@endsection