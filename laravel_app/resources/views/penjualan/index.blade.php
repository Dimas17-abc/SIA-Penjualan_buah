@extends('layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-shopping-cart me-2"></i>Daftar Transaksi Penjualan
                </h6>
                <div class="d-flex">
                    <a href="{{ route('penjualan.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-cash-register me-1"></i>Transaksi Baru
                    </a>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter -->
                <div class="row mb-4">
                    <div class="col-md-8">
                        <form method="GET" class="row g-2">
                            <div class="col-md-3">
                                <input type="date" name="start_date" class="form-control form-control-sm" 
                                       value="{{ request('start_date') }}" placeholder="Tanggal Awal">
                            </div>
                            <div class="col-md-3">
                                <input type="date" name="end_date" class="form-control form-control-sm" 
                                       value="{{ request('end_date') }}" placeholder="Tanggal Akhir">
                            </div>
                            <div class="col-md-3">
                                <select name="status" class="form-control form-control-sm">
                                    <option value="">Semua Status</option>
                                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="piutang" {{ request('status') == 'piutang' ? 'selected' : '' }}>Piutang</option>
                                    <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    <i class="fas fa-filter me-1"></i>Filter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Tanggal</th>
                                <th>No. Transaksi</th>
                                <th>Pelanggan</th>
                                <th>Total</th>
                                <th>Pembayaran</th>
                                <th>Status</th>
                                <th>Kasir</th>
                                <th width="120">Aksi</th>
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
                                <td>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $penjualan->jenis_pembayaran == 'tunai' ? 'success' : ($penjualan->jenis_pembayaran == 'kredit' ? 'warning' : 'info') }}">
                                        {{ ucfirst($penjualan->jenis_pembayaran) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-status badge-{{ $penjualan->status }}">
                                        {{ ucfirst($penjualan->status) }}
                                    </span>
                                </td>
                                <td>{{ $penjualan->user->name }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('penjualan.show', $penjualan->id) }}" 
                                           class="btn btn-info btn-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('penjualan.invoice', $penjualan->id) }}" 
                                           target="_blank" class="btn btn-secondary btn-sm" title="Invoice">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        @if($penjualan->status == 'piutang')
                                        <button type="button" class="btn btn-success btn-sm" 
                                                data-bs-toggle="modal" data-bs-target="#bayarModal{{ $penjualan->id }}"
                                                title="Bayar Piutang">
                                            <i class="fas fa-money-bill"></i>
                                        </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Modal Bayar Piutang -->
                            @if($penjualan->status == 'piutang')
                            <div class="modal fade" id="bayarModal{{ $penjualan->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('penjualan.bayar-piutang', $penjualan->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Bayar Piutang</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label">No. Transaksi</label>
                                                    <input type="text" class="form-control" 
                                                           value="{{ $penjualan->kode_transaksi }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Pelanggan</label>
                                                    <input type="text" class="form-control" 
                                                           value="{{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Total Piutang</label>
                                                    <input type="text" class="form-control" 
                                                           value="Rp {{ number_format($penjualan->grand_total - $penjualan->uang_dibayar, 0, ',', '.') }}" readonly>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Jumlah Bayar <span class="text-danger">*</span></label>
                                                    <input type="number" name="jumlah_bayar" class="form-control" 
                                                           min="1" max="{{ $penjualan->grand_total - $penjualan->uang_dibayar }}" required>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($penjualans instanceof \Illuminate\Pagination\LengthAwarePaginator)
                <div class="d-flex justify-content-center mt-3">
                    {{ $penjualans->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        $('.data-table').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            order: [[1, 'desc']]
        });
    });
</script>
@endpush
@endsection