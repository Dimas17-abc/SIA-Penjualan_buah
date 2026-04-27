@extends('layouts.app')

@section('title', 'Daftar Penjualan')
@section('page-title', 'Penjualan')
@section('page-subtitle', 'Daftar Transaksi Penjualan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Penjualan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Daftar Transaksi Penjualan</h5>
                    <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Transaksi Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>Status</label>
                        <select class="form-select form-select-sm" id="statusFilter">
                            <option value="">Semua Status</option>
                            <option value="selesai">Selesai</option>
                            <option value="piutang">Piutang</option>
                            <option value="batal">Batal</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label>Tanggal Mulai</label>
                        <input type="date" class="form-control form-control-sm" id="startDate">
                    </div>
                    <div class="col-md-3">
                        <label>Tanggal Akhir</label>
                        <input type="date" class="form-control form-control-sm" id="endDate">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-sm btn-outline-primary me-2" id="btnFilter">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <button class="btn btn-sm btn-outline-secondary" id="btnReset">
                            <i class="fas fa-redo me-1"></i>Reset
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Tanggal</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Pembayaran</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($penjualans as $penjualan)
                            <tr>
                                <td>
                                    <strong>{{ $penjualan->kode_transaksi }}</strong>
                                </td>
                                <td>{{ $penjualan->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    {{ $penjualan->pelanggan->nama ?? 'Umum' }}
                                    @if($penjualan->pelanggan)
                                    <br><small class="text-muted">{{ $penjualan->pelanggan->kode_pelanggan }}</small>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <strong>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = [
                                            'selesai' => 'success',
                                            'piutang' => 'warning',
                                            'batal' => 'danger',
                                            'draft' => 'secondary'
                                        ][$penjualan->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $badgeClass }}">
                                        {{ ucfirst($penjualan->status) }}
                                    </span>
                                </td>
                                <td>
                                    <small class="text-muted">{{ ucfirst($penjualan->jenis_pembayaran) }}</small>
                                    @if($penjualan->jenis_pembayaran == 'kredit')
                                    <br>
                                    <small class="text-danger">
                                        Jatuh Tempo: {{ $penjualan->tanggal->addDays($penjualan->jatuh_tempo)->format('d/m/Y') }}
                                    </small>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('penjualan.show', $penjualan->id) }}" 
                                           class="btn btn-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('penjualan.invoice', $penjualan->id) }}" 
                                           class="btn btn-secondary" title="Cetak" target="_blank">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger" 
                                                title="Hapus"
                                                onclick="confirmDelete({{ $penjualan->id }})">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="empty-state">
                                        <i class="fas fa-receipt fa-3x text-muted mb-3"></i>
                                        <h6 class="text-muted">Belum ada transaksi penjualan</h6>
                                        <p class="text-muted small">Mulai dengan membuat transaksi baru</p>
                                        <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus me-1"></i>Buat Transaksi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($penjualans->hasPages())
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        <p class="mb-0 text-muted">
                            Menampilkan {{ $penjualans->firstItem() }} - {{ $penjualans->lastItem() }} dari {{ $penjualans->total() }} transaksi
                        </p>
                    </div>
                    <div>
                        {{ $penjualans->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Filter
        $('#btnFilter').on('click', function() {
            let params = [];
            
            const status = $('#statusFilter').val();
            if (status) {
                params.push('status=' + status);
            }
            
            const startDate = $('#startDate').val();
            const endDate = $('#endDate').val();
            
            if (startDate && endDate) {
                params.push('start_date=' + startDate);
                params.push('end_date=' + endDate);
            }
            
            if (params.length > 0) {
                window.location.href = '{{ route("penjualan.index") }}?' + params.join('&');
            }
        });
        
        // Reset filter
        $('#btnReset').on('click', function() {
            window.location.href = '{{ route("penjualan.index") }}';
        });
        
        // Set tanggal default
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        
        $('#startDate').val(firstDay.toISOString().split('T')[0]);
        $('#endDate').val(today.toISOString().split('T')[0]);
    });
    
    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Transaksi?',
            text: "Transaksi yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("penjualan") }}/' + id,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire(
                            'Terhapus!',
                            'Transaksi berhasil dihapus.',
                            'success'
                        ).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr) {
                        Swal.fire(
                            'Error!',
                            'Gagal menghapus transaksi.',
                            'error'
                        );
                    }
                });
            }
        });
    }
</script>
@endpush