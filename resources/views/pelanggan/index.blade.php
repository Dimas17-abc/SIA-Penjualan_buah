@extends('layouts.app')

@section('title', 'Daftar Pelanggan')
@section('page-title', 'Pelanggan')
@section('page-subtitle', 'Daftar Pelanggan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Pelanggan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-6 mb-3">
                <div class="card border-start-primary h-100">
                    <div class="card-body py-3">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <div class="small text-muted fw-semibold">Total Pelanggan</div>
                                <div class="h5 fw-bold mb-0">{{ $totalPelanggan }}</div>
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
                                <div class="small text-muted fw-semibold">Total Piutang</div>
                                <div class="h5 fw-bold mb-0">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-file-invoice-dollar text-success fa-lg"></i>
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
                                <div class="small text-muted fw-semibold">Pelanggan Aktif</div>
                                <div class="h5 fw-bold mb-0">{{ $activeCustomers }}</div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <div class="bg-info bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-user-check text-info fa-lg"></i>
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
                                <div class="small text-muted fw-semibold">Ada Piutang</div>
                                <div class="h5 fw-bold mb-0">{{ $withDebt }}</div>
                            </div>
                            <div class="flex-shrink-0 ms-2">
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="fas fa-exclamation-triangle text-warning fa-lg"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Card -->
        <div class="card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-users text-primary me-2"></i>Daftar Pelanggan
                        </h5>
                        <p class="text-muted small mb-0">
                            Total {{ $pelanggans->total() }} pelanggan terdaftar
                            @if(request('tipe') || request('piutang') || request('search'))
                            <span class="text-primary">(Filtered)</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="d-flex flex-wrap gap-2 w-100 w-md-auto">
                        <!-- Search Form -->
                        <form method="GET" id="searchForm" class="flex-grow-1" style="min-width: 250px; max-width: 400px;">
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" name="search" class="form-control border-start-0 ps-0" 
                                       placeholder="Cari pelanggan..." 
                                       value="{{ request('search') }}"
                                       onkeypress="if(event.keyCode == 13) this.form.submit()">
                                @if(request('search'))
                                <a href="{{ route('pelanggan.index', array_merge(request()->except('search'), ['page' => 1])) }}" 
                                   class="input-group-text bg-white">
                                    <i class="fas fa-times text-muted"></i>
                                </a>
                                @endif
                            </div>
                            <!-- Hidden filter fields -->
                            <input type="hidden" name="tipe" value="{{ request('tipe') }}">
                            <input type="hidden" name="piutang" value="{{ request('piutang') }}">
                        </form>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2">
                            <!-- Filter Dropdown -->
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-filter me-1"></i>Filter
                                    @if($activeFilterCount > 0)
                                    <span class="badge bg-primary ms-1">{{ $activeFilterCount }}</span>
                                    @endif
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><h6 class="dropdown-header">Filter Tipe</h6></li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['tipe', 'page']))) }}">
                                            Semua Tipe
                                            @if(!request('tipe'))
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['page']), ['tipe' => 'retail'])) }}">
                                            <div>
                                                <i class="fas fa-user me-2"></i>Retail
                                            </div>
                                            @if(request('tipe') == 'retail')
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['page']), ['tipe' => 'reseller'])) }}">
                                            <div>
                                                <i class="fas fa-tag me-2"></i>Reseller
                                            </div>
                                            @if(request('tipe') == 'reseller')
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['page']), ['tipe' => 'grosir'])) }}">
                                            <div>
                                                <i class="fas fa-store me-2"></i>Grosir
                                            </div>
                                            @if(request('tipe') == 'grosir')
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><h6 class="dropdown-header">Filter Piutang</h6></li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['piutang', 'page']))) }}">
                                            Semua Status
                                            @if(!request('piutang'))
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['page']), ['piutang' => 'yes'])) }}">
                                            <div>
                                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>Ada Piutang
                                            </div>
                                            @if(request('piutang') == 'yes')
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item d-flex justify-content-between align-items-center" 
                                           href="{{ route('pelanggan.index', array_merge(request()->except(['page']), ['piutang' => 'no'])) }}">
                                            <div>
                                                <i class="fas fa-check-circle text-success me-2"></i>Lunas
                                            </div>
                                            @if(request('piutang') == 'no')
                                            <i class="fas fa-check text-success"></i>
                                            @endif
                                        </a>
                                    </li>
                                    @if(request('tipe') || request('piutang'))
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="{{ route('pelanggan.index') }}">
                                            <i class="fas fa-times me-2"></i>Reset Filter
                                        </a>
                                    </li>
                                    @endif
                                </ul>
                            </div>

                            <!-- Active Filters Badges -->
                            @if(request('tipe') || request('piutang'))
                            <div class="d-flex gap-1">
                                @if(request('tipe'))
                                <span class="badge bg-primary d-flex align-items-center">
                                    Tipe: {{ ucfirst(request('tipe')) }}
                                    <a href="{{ route('pelanggan.index', array_merge(request()->except(['tipe', 'page']))) }}" 
                                       class="text-white ms-1" style="text-decoration: none; font-size: 0.7rem;">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </span>
                                @endif
                                @if(request('piutang') == 'yes')
                                <span class="badge bg-warning text-dark d-flex align-items-center">
                                    Ada Piutang
                                    <a href="{{ route('pelanggan.index', array_merge(request()->except(['piutang', 'page']))) }}" 
                                       class="text-dark ms-1" style="text-decoration: none; font-size: 0.7rem;">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </span>
                                @elseif(request('piutang') == 'no')
                                <span class="badge bg-success d-flex align-items-center">
                                    Lunas
                                    <a href="{{ route('pelanggan.index', array_merge(request()->except(['piutang', 'page']))) }}" 
                                       class="text-white ms-1" style="text-decoration: none; font-size: 0.7rem;">
                                        <i class="fas fa-times"></i>
                                    </a>
                                </span>
                                @endif
                            </div>
                            @endif

                            <!-- Add Button -->
                            <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                <!-- Alerts -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-check-circle me-2"></i>
                        <div class="flex-grow-1">{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif

                <!-- Table -->
                @if($pelanggans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3" style="width: 50px;">#</th>
                                <th>Pelanggan</th>
                                <th class="text-center" style="width: 100px;">Tipe</th>
                                <th class="text-center" style="width: 120px;">Piutang</th>
                                <th class="text-center" style="width: 100px;">Transaksi</th>
                                <th class="text-center" style="width: 80px;">Status</th>
                                <th class="text-center pe-3" style="width: 120px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pelanggans as $pelanggan)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-semibold text-muted">
                                        {{ ($pelanggans->currentPage() - 1) * $pelanggans->perPage() + $loop->iteration }}
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="avatar-sm rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center">
                                                <span class="text-primary fw-bold">
                                                    {{ strtoupper(substr($pelanggan->nama_pelanggan, 0, 1)) }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-semibold">
                                                <a href="{{ route('pelanggan.show', $pelanggan) }}" class="text-dark text-decoration-none">
                                                    {{ $pelanggan->nama_pelanggan }}
                                                </a>
                                                <small class="text-muted ms-1">({{ $pelanggan->kode_pelanggan }})</small>
                                            </h6>
                                            <div class="text-muted small">
                                                @if($pelanggan->telepon)
                                                <div class="d-inline-flex align-items-center me-3">
                                                    <i class="fas fa-phone fa-xs me-1"></i>
                                                    <span>{{ $pelanggan->telepon }}</span>
                                                </div>
                                                @endif
                                                @if($pelanggan->email)
                                                <div class="d-inline-flex align-items-center">
                                                    <i class="fas fa-envelope fa-xs me-1"></i>
                                                    <span class="text-truncate" style="max-width: 150px;">{{ $pelanggan->email }}</span>
                                                </div>
                                                @endif
                                            </div>
                                            @if($pelanggan->alamat)
                                            <div class="text-muted small mt-1">
                                                <i class="fas fa-map-marker-alt fa-xs me-1"></i>
                                                {{ Str::limit($pelanggan->alamat, 40) }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    @if($pelanggan->tipe == 'grosir')
                                    <span class="badge bg-success">
                                        <i class="fas fa-store me-1"></i>Grosir
                                    </span>
                                    @elseif($pelanggan->tipe == 'reseller')
                                    <span class="badge bg-primary">
                                        <i class="fas fa-tag me-1"></i>Reseller
                                    </span>
                                    @else
                                    <span class="badge bg-secondary">
                                        <i class="fas fa-user me-1"></i>Retail
                                    </span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($pelanggan->saldo_piutang > 0)
                                    <div>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-clock me-1"></i>
                                            Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}
                                        </span>
                                        <div class="text-danger small mt-1">Belum Lunas</div>
                                    </div>
                                    @else
                                    <div>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1"></i>Lunas
                                        </span>
                                        <div class="text-success small mt-1">Tidak ada piutang</div>
                                    </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="fw-bold">{{ $pelanggan->penjualans_count ?? $pelanggan->penjualans->count() }}</div>
                                    <div class="text-muted small">transaksi</div>
                                </td>
                                <td class="text-center">
                                    @if($pelanggan->saldo_piutang <= 0)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                    @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-exclamation-triangle me-1"></i>Ada Piutang
                                    </span>
                                    @endif
                                </td>
                                <td class="text-center pe-3">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <a href="{{ route('pelanggan.show', $pelanggan) }}" 
                                           class="btn btn-outline-info" 
                                           data-bs-toggle="tooltip" 
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pelanggan.edit', $pelanggan) }}" 
                                           class="btn btn-outline-warning" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-outline-danger" 
                                                onclick="confirmDelete({{ $pelanggan->id }})"
                                                data-bs-toggle="tooltip" 
                                                title="Hapus">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                        <form id="delete-form-{{ $pelanggan->id }}" 
                                              action="{{ route('pelanggan.destroy', $pelanggan) }}" 
                                              method="POST" class="d-none">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($pelanggans->hasPages())
                <div class="card-footer bg-white border-top-0 pt-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                        <div class="text-muted small mb-2 mb-md-0">
                            Menampilkan {{ $pelanggans->firstItem() }} - {{ $pelanggans->lastItem() }} dari {{ $pelanggans->total() }} pelanggan
                        </div>
                        <div>
                            <!-- Keep filter parameters in pagination -->
                            {{ $pelanggans->appends(request()->except('page'))->onEachSide(1)->links('vendor.pagination.bootstrap-5-sm') }}
                        </div>
                    </div>
                </div>
                @endif
                
                @else
                <!-- Empty State -->
                <div class="text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-users fa-4x text-muted opacity-25"></i>
                    </div>
                    <h5 class="text-muted mb-3">Tidak ada pelanggan ditemukan</h5>
                    <p class="text-muted mb-4">
                        @if(request('search') || request('tipe') || request('piutang'))
                        Coba ubah filter atau kata kunci pencarian
                        @else
                        Mulai dengan menambahkan pelanggan baru
                        @endif
                    </p>
                    @if(request('search') || request('tipe') || request('piutang'))
                    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-redo me-1"></i>Reset Filter
                    </a>
                    @endif
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Pelanggan
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Piutang -->
<div class="modal fade" id="piutangModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">
                    <i class="fas fa-file-invoice-dollar text-warning me-2"></i>
                    Rekap Piutang Pelanggan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        <div>
                            <h6 class="mb-1">Total Piutang Belum Lunas</h6>
                            <h4 class="fw-bold text-warning mb-0" id="totalPiutang">Rp 0</h4>
                        </div>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead class="table-light">
                            <tr>
                                <th>Pelanggan</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-end">Jumlah Piutang</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody id="piutangList">
                            <!-- Daftar pelanggan dengan piutang akan diisi via JavaScript -->
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="2" class="text-end fw-bold">Total:</td>
                                <td class="text-end fw-bold" id="modalTotalPiutang">Rp 0</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="window.location.href='{{ route('penjualan.index') }}?status=piutang'">
                    <i class="fas fa-list me-1"></i>Lihat Transaksi Piutang
                </button>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Stat Cards */
    .card.border-start-primary { border-left-color: #4e73df !important; }
    .card.border-start-success { border-left-color: #1cc88a !important; }
    .card.border-start-info { border-left-color: #36b9cc !important; }
    .card.border-start-warning { border-left-color: #f6c23e !important; }
    
    /* Avatar */
    .avatar-sm {
        width: 40px;
        height: 40px;
    }
    
    /* Table */
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
        color: #6c757d;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        white-space: nowrap;
    }
    
    .table td {
        vertical-align: middle;
        padding: 1rem 0.5rem;
    }
    
    .table tbody tr:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    /* Badges */
    .badge {
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
    /* Active Filter Badges */
    .badge a {
        text-decoration: none;
        font-size: 0.7rem;
    }
    
    .badge a:hover {
        opacity: 0.8;
    }
    
    /* Button Group */
    .btn-group-sm .btn {
        padding: 0.25rem 0.5rem;
        border-radius: 0.25rem !important;
    }
    
    .btn-group-sm .btn:first-child {
        border-top-left-radius: 0.25rem !important;
        border-bottom-left-radius: 0.25rem !important;
    }
    
    .btn-group-sm .btn:last-child {
        border-top-right-radius: 0.25rem !important;
        border-bottom-right-radius: 0.25rem !important;
    }
    
    /* Dropdown Check Marks */
    .dropdown-item .fa-check {
        font-size: 0.8rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.85rem;
        }
        
        .avatar-sm {
            width: 36px;
            height: 36px;
        }
        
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
        
        .active-filters {
            order: 3;
            width: 100%;
            margin-top: 0.5rem;
        }
        
        .active-filters .badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
    }
    
    @media (max-width: 576px) {
        .table td, .table th {
            padding: 0.75rem 0.25rem;
        }
        
        .btn-group-sm .btn {
            padding: 0.2rem 0.4rem;
            font-size: 0.7rem;
        }
        
        .dropdown-menu {
            font-size: 0.85rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialize tooltips
        $('[data-bs-toggle="tooltip"]').tooltip({
            trigger: 'hover'
        });
        
        // Show piutang modal if there's debt
        let totalPiutang = 0;
        let piutangPelanggan = [];
        
        @foreach($pelanggans as $pelanggan)
        @if($pelanggan->saldo_piutang > 0)
        totalPiutang += {{ $pelanggan->saldo_piutang }};
        piutangPelanggan.push({
            nama: '{{ addslashes($pelanggan->nama_pelanggan) }}',
            kode: '{{ $pelanggan->kode_pelanggan }}',
            tipe: '{{ $pelanggan->tipe }}',
            piutang: {{ $pelanggan->saldo_piutang }},
            status: '{{ $pelanggan->saldo_piutang > 0 ? "ada piutang" : "lunas" }}'
        });
        @endif
        @endforeach
        
        if (totalPiutang > 0) {
            // Format total piutang
            const formattedTotal = 'Rp ' + totalPiutang.toLocaleString('id-ID');
            $('#totalPiutang').text(formattedTotal);
            $('#modalTotalPiutang').text(formattedTotal);
            
            // Fill piutang list
            let listHtml = '';
            piutangPelanggan.forEach(function(pelanggan) {
                let tipeBadge = '';
                let statusBadge = '';
                
                if (pelanggan.tipe === 'grosir') {
                    tipeBadge = '<span class="badge bg-success">Grosir</span>';
                } else if (pelanggan.tipe === 'reseller') {
                    tipeBadge = '<span class="badge bg-primary">Reseller</span>';
                } else {
                    tipeBadge = '<span class="badge bg-secondary">Retail</span>';
                }
                
                statusBadge = pelanggan.status === 'lunas' 
                    ? '<span class="badge bg-success">Lunas</span>' 
                    : '<span class="badge bg-warning text-dark">Ada Piutang</span>';
                
                listHtml += `
                    <tr>
                        <td>
                            <div class="fw-semibold">${pelanggan.nama}</div>
                            <small class="text-muted">${pelanggan.kode}</small>
                        </td>
                        <td class="text-center">${tipeBadge}</td>
                        <td class="text-end">
                            <span class="fw-bold text-warning">
                                Rp ${pelanggan.piutang.toLocaleString('id-ID')}
                            </span>
                        </td>
                        <td class="text-center">${statusBadge}</td>
                    </tr>
                `;
            });
            $('#piutangList').html(listHtml);
        }
    });
    
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus pelanggan ini?')) {
            document.getElementById('delete-form-' + id).submit();
        }
    }
</script>
@endpush
@endsection