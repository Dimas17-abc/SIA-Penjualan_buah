@extends('layouts.app')

@section('title', 'Detail Penjualan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-eye me-2"></i>Detail Transaksi: {{ $penjualan->kode_transaksi }}
                </h6>
                <div>
                    <a href="{{ route('penjualan.invoice', $penjualan->id) }}" 
                       target="_blank" class="btn btn-secondary btn-sm me-2">
                        <i class="fas fa-print me-1"></i>Cetak Invoice
                    </a>
                    <a href="{{ route('penjualan.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- Informasi Transaksi -->
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold">Informasi Transaksi</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td width="40%"><strong>No. Transaksi</strong></td>
                                        <td>: {{ $penjualan->kode_transaksi }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Tanggal</strong></td>
                                        <td>: {{ $penjualan->tanggal->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Pelanggan</strong></td>
                                        <td>: {{ $penjualan->pelanggan->nama_pelanggan ?? 'Umum' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kasir</strong></td>
                                        <td>: {{ $penjualan->user->name }}</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h6 class="m-0 font-weight-bold">Informasi Pembayaran</h6>
                            </div>
                            <div class="card-body">
                                <table class="table table-sm">
                                    <tr>
                                        <td width="40%"><strong>Status</strong></td>
                                        <td>
                                            <span class="badge badge-status badge-{{ $penjualan->status }}">
                                                {{ ucfirst($penjualan->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td><strong>Metode Pembayaran</strong></td>
                                        <td>: {{ ucfirst($penjualan->jenis_pembayaran) }}</td>
                                    </tr>
                                    @if($penjualan->jenis_pembayaran == 'kredit')
                                    <tr>
                                        <td><strong>Jatuh Tempo</strong></td>
                                        <td>: {{ \Carbon\Carbon::parse($penjualan->tanggal)->addDays($penjualan->jatuh_tempo)->format('d/m/Y') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Sisa Piutang</strong></td>
                                        <td>: 
                                            <strong class="text-warning">
                                                Rp {{ number_format($penjualan->grand_total - $penjualan->uang_dibayar, 0, ',', '.') }}
                                            </strong>
                                        </td>
                                    </tr>
                                    @endif
                                    @if($penjualan->jenis_pembayaran == 'tunai')
                                    <tr>
                                        <td><strong>Uang Dibayar</strong></td>
                                        <td>: Rp {{ number_format($penjualan->uang_dibayar, 0, ',', '.') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kembalian</strong></td>
                                        <td>: Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
                                    </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Items -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold">Detail Barang</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Produk</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Qty</th>
                                        <th class="text-end">Diskon</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($penjualan->details as $detail)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $detail->produk->nama_produk }}</strong><br>
                                            <small class="text-muted">{{ $detail->produk->kode_produk }}</small>
                                        </td>
                                        <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td class="text-end">{{ $detail->jumlah }} {{ $detail->produk->satuan }}</td>
                                        <td class="text-end">Rp {{ number_format($detail->diskon_item, 0, ',', '.') }}</td>
                                        <td class="text-end">
                                            <strong>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</strong>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td class="text-end"><strong>Subtotal</strong></td>
                                        <td class="text-end"><strong>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td class="text-end"><strong>Diskon</strong></td>
                                        <td class="text-end"><strong>- Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    <tr>
                                        <td colspan="4"></td>
                                        <td class="text-end"><strong>Pajak</strong></td>
                                        <td class="text-end"><strong>+ Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    <tr class="table-active">
                                        <td colspan="4"></td>
                                        <td class="text-end"><strong>GRAND TOTAL</strong></td>
                                        <td class="text-end">
                                            <strong class="text-primary fs-5">
                                                Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}
                                            </strong>
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Catatan -->
                @if($penjualan->catatan)
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <h6 class="m-0 font-weight-bold">Catatan</h6>
                    </div>
                    <div class="card-body">
                        <p class="mb-0">{{ $penjualan->catatan }}</p>
                    </div>
                </div>
                @endif

                <!-- Form Bayar Piutang (jika status piutang) -->
                @if($penjualan->status == 'piutang')
                <div class="card">
                    <div class="card-header bg-warning text-white">
                        <h6 class="m-0 font-weight-bold">
                            <i class="fas fa-money-bill-wave me-2"></i>Bayar Piutang
                        </h6>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('penjualan.bayar-piutang', $penjualan->id) }}" method="POST">
                            @csrf
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Sisa Piutang</label>
                                        <input type="text" class="form-control bg-light" 
                                               value="Rp {{ number_format($penjualan->grand_total - $penjualan->uang_dibayar, 0, ',', '.') }}" 
                                               readonly>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Jumlah Bayar <span class="text-danger">*</span></label>
                                        <input type="number" name="jumlah_bayar" class="form-control" 
                                               min="1" max="{{ $penjualan->grand_total - $penjualan->uang_dibayar }}"
                                               required>
                                    </div>
                                </div>
                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary w-100">
                                        <i class="fas fa-check-circle me-1"></i>Simpan Pembayaran
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                @endif

                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-between mt-4">
                    <div>
                        @if($penjualan->status == 'draft')
                        <form action="{{ route('penjualan.destroy', $penjualan->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" 
                                    onclick="return confirm('Yakin ingin menghapus transaksi ini?')">
                                <i class="fas fa-trash me-1"></i>Hapus Transaksi
                            </button>
                        </form>
                        @endif
                    </div>
                    <div>
                        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection