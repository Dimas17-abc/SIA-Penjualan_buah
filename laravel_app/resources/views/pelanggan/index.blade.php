@extends('layouts.app')

@section('title', 'Daftar Pelanggan')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-users me-2"></i>Daftar Pelanggan
                </h6>
                <div class="d-flex">
                    <form method="GET" class="d-flex me-2">
                        <input type="text" name="search" class="form-control form-control-sm" 
                               placeholder="Cari pelanggan..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary btn-sm ms-2">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    <a href="{{ route('pelanggan.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus me-1"></i>Tambah Pelanggan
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
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover data-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Kode</th>
                                <th>Nama Pelanggan</th>
                                <th>Kontak</th>
                                <th>Tipe</th>
                                <th>Piutang</th>
                                <th>Transaksi</th>
                                <th width="100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pelanggans as $pelanggan)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $pelanggan->kode_pelanggan }}</span>
                                </td>
                                <td>
                                    <strong>{{ $pelanggan->nama_pelanggan }}</strong><br>
                                    <small class="text-muted">{{ $pelanggan->alamat }}</small>
                                </td>
                                <td>
                                    @if($pelanggan->telepon)
                                    <div><i class="fas fa-phone me-1"></i> {{ $pelanggan->telepon }}</div>
                                    @endif
                                    @if($pelanggan->email)
                                    <div><i class="fas fa-envelope me-1"></i> {{ $pelanggan->email }}</div>
                                    @endif
                                </td>
                                <td>
                                    @if($pelanggan->tipe == 'grosir')
                                    <span class="badge bg-success">Grosir</span>
                                    @elseif($pelanggan->tipe == 'reseller')
                                    <span class="badge bg-primary">Reseller</span>
                                    @else
                                    <span class="badge bg-secondary">Retail</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pelanggan->saldo_piutang > 0)
                                    <span class="badge bg-warning">
                                        Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}
                                    </span>
                                    @else
                                    <span class="badge bg-success">Lunas</span>
                                    @endif
                                </td>
                                <td>
                                    {{ $pelanggan->penjualan_count ?? 0 }} transaksi
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('pelanggan.show', $pelanggan) }}" 
                                           class="btn btn-info btn-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('pelanggan.edit', $pelanggan) }}" 
                                           class="btn btn-warning btn-sm" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" 
                                                class="btn btn-danger btn-sm" 
                                                onclick="confirmDelete({{ $pelanggan->id }})"
                                                title="Hapus">
                                            <i class="fas fa-trash"></i>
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
                    
                    <!-- Pagination -->
                    @if($pelanggans instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="d-flex justify-content-center mt-3">
                        {{ $pelanggans->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Piutang -->
<div class="modal fade" id="piutangModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Rekap Piutang Pelanggan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Total piutang: 
                    <strong id="totalPiutang">Rp 0</strong>
                </div>
                <ul id="piutangList" class="list-group">
                    <!-- Daftar pelanggan dengan piutang -->
                </ul>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Hitung total piutang
        let totalPiutang = 0;
        let piutangPelanggan = [];
        
        @foreach($pelanggans as $pelanggan)
        @if($pelanggan->saldo_piutang > 0)
        totalPiutang += {{ $pelanggan->saldo_piutang }};
        piutangPelanggan.push({
            nama: '{{ $pelanggan->nama_pelanggan }}',
            piutang: {{ $pelanggan->saldo_piutang }}
        });
        @endif
        @endforeach
        
        if (totalPiutang > 0) {
            // Format total piutang
            $('#totalPiutang').text('Rp ' + totalPiutang.toLocaleString('id-ID'));
            
            // Isi daftar piutang
            let listHtml = '';
            piutangPelanggan.forEach(function(pelanggan) {
                listHtml += `
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        ${pelanggan.nama}
                        <span class="badge bg-warning">
                            Rp ${pelanggan.piutang.toLocaleString('id-ID')}
                        </span>
                    </li>
                `;
            });
            $('#piutangList').html(listHtml);
            
            // Tampilkan modal
            $('#piutangModal').modal('show');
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