@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('page-title', 'Penjualan')
@section('page-subtitle', 'Detail Transaksi')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Detail Transaksi</h5>
                    <div>
                        <a href="{{ route('penjualan.invoice', $penjualan->id) }}" 
                           class="btn btn-secondary btn-sm" target="_blank">
                            <i class="fas fa-print me-1"></i>Cetak Invoice
                        </a>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!-- Informasi Transaksi -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Transaksi</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <th width="40%">Kode Transaksi</th>
                                        <td>{{ $penjualan->kode_transaksi }}</td>
                                    </tr>
                                    <tr>
                                        <th>Tanggal</th>
                                        <td>{{ $penjualan->tanggal->format('d F Y') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pelanggan</th>
                                        <td>{{ $penjualan->pelanggan->nama ?? 'Umum' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kasir</th>
                                        <td>{{ $penjualan->user->name }}</td>
                                    </tr>
                                    <tr>
                                        <th>Jenis Pembayaran</th>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($penjualan->jenis_pembayaran) }}</span>
                                            @if($penjualan->jenis_pembayaran == 'kredit' && $penjualan->jatuh_tempo)
                                            <br>
                                            <small class="text-muted">
                                                Jatuh Tempo: {{ $penjualan->tanggal->addDays($penjualan->jatuh_tempo)->format('d F Y') }}
                                            </small>
                                            @endif
                                        </td>
                                    </tr>
                                    <tr>
                                        <th>Status</th>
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
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="mb-0"><i class="fas fa-money-bill-wave me-2"></i>Ringkasan Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <th width="40%">Total Item</th>
                                        <td class="text-end">{{ $penjualan->details->sum('jumlah') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Subtotal</th>
                                        <td class="text-end">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Diskon</th>
                                        <td class="text-end">Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Pajak</th>
                                        <td class="text-end">Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th><strong>Grand Total</strong></th>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    @if($penjualan->jenis_pembayaran == 'kredit')
                                    <tr>
                                        <th>Uang Dibayar</th>
                                        <td class="text-end">Rp {{ number_format($penjualan->uang_dibayar, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr class="table-warning">
                                        <th><strong>Sisa Piutang</strong></th>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($penjualan->grand_total - $penjualan->uang_dibayar, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    @else
                                    <tr>
                                        <th>Uang Dibayar</th>
                                        <td class="text-end">Rp {{ number_format($penjualan->uang_dibayar, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <th>Kembalian</th>
                                        <td class="text-end">Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Produk -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-boxes me-2"></i>Detail Produk</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Produk</th>
                                        <th class="text-center">Harga</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-center">Diskon</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penjualan->details as $index => $detail)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <div>
                                                <strong>{{ $detail->produk->nama_produk }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $detail->produk->kode_produk }}</small>
                                            </div>
                                        </td>
                                        <td class="text-center">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td class="text-center">{{ $detail->jumlah }} {{ $detail->produk->satuan }}</td>
                                        <td class="text-center">Rp {{ number_format($detail->diskon_item, 0, ',', '.') }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td class="text-center"><strong>Total</strong></td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Catatan -->
                @if($penjualan->catatan)
                <div class="card">
                    <div class="card-header bg-light">
                        <h6 class="mb-0"><i class="fas fa-sticky-note me-2"></i>Catatan</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $penjualan->catatan }}</p>
                    </div>
                </div>
                @endif

                <!-- Bayar Piutang Form -->
                @if($penjualan->status == 'piutang' && $penjualan->grand_total > $penjualan->uang_dibayar)
                <div class="card mt-4 border-warning">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-money-check-alt me-2"></i>Pembayaran Piutang</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('penjualan.bayar-piutang', $penjualan->id) }}" method="POST" 
                              id="bayarPiutangForm">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Sisa Piutang</label>
                                        <input type="text" class="form-control bg-light" readonly
                                               value="Rp {{ number_format($penjualan->grand_total - $penjualan->uang_dibayar, 0, ',', '.') }}">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Bayar <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="jumlah_bayar" class="form-control" 
                                                   min="1" max="{{ $penjualan->grand_total - $penjualan->uang_dibayar }}"
                                                   required>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success w-100">
                                        <i class="fas fa-check-circle me-1"></i>Bayar Piutang
                                    </button>
                                </div>
                            </div>
                        </form>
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
    // Validasi form bayar piutang
    $('#bayarPiutangForm').on('submit', function(e) {
        e.preventDefault();
        
        const sisa = {{ $penjualan->grand_total - $penjualan->uang_dibayar }};
        const jumlahBayar = parseFloat($('input[name="jumlah_bayar"]').val());
        
        if (jumlahBayar > sisa) {
            Swal.fire({
                icon: 'error',
                title: 'Jumlah Bayar Melebihi Sisa Piutang',
                text: `Sisa piutang: Rp ${formatNumber(sisa)}`
            });
            return false;
        }
        
        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: `Anda akan membayar Rp ${formatNumber(jumlahBayar)} dari total piutang Rp ${formatNumber(sisa)}`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Bayar',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $(this).off('submit').submit();
            }
        });
    });
    
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
</script>
@endpush