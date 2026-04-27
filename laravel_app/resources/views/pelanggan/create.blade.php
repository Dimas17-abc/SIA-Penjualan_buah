@extends('layouts.app')

@section('title', 'Tambah Pelanggan')

@section('content')
<div class="row">
    <div class="col-md-8 mx-auto">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-user-plus me-2"></i>Tambah Pelanggan Baru
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Pelanggan <span class="text-danger">*</span></label>
                                <input type="text" name="kode_pelanggan" 
                                       class="form-control @error('kode_pelanggan') is-invalid @enderror"
                                       value="{{ old('kode_pelanggan') }}" required>
                                @error('kode_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Contoh: PLG001, PLG002</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Pelanggan <span class="text-danger">*</span></label>
                                <input type="text" name="nama_pelanggan" 
                                       class="form-control @error('nama_pelanggan') is-invalid @enderror"
                                       value="{{ old('nama_pelanggan') }}" required>
                                @error('nama_pelanggan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email') }}">
                                @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Telepon</label>
                                <input type="text" name="telepon" 
                                       class="form-control @error('telepon') is-invalid @enderror"
                                       value="{{ old('telepon') }}">
                                @error('telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tipe Pelanggan <span class="text-danger">*</span></label>
                                <select name="tipe" class="form-control @error('tipe') is-invalid @enderror" required>
                                    <option value="retail" {{ old('tipe') == 'retail' ? 'selected' : '' }}>Retail</option>
                                    <option value="grosir" {{ old('tipe') == 'grosir' ? 'selected' : '' }}>Grosir</option>
                                    <option value="reseller" {{ old('tipe') == 'reseller' ? 'selected' : '' }}>Reseller</option>
                                </select>
                                @error('tipe')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Batas Kredit (Rp)</label>
                                <input type="number" name="batas_kredit" 
                                       class="form-control @error('batas_kredit') is-invalid @enderror"
                                       value="{{ old('batas_kredit') }}" min="0" step="100000">
                                @error('batas_kredit')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika tidak ada batas kredit</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" rows="4" 
                                          class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan Pelanggan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Generate kode pelanggan otomatis
    function generateKode() {
        const prefix = 'PLG';
        const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
        const kode = prefix + random;
        document.querySelector('input[name="kode_pelanggan"]').value = kode;
    }
    
    // Jika kode kosong, generate otomatis
    document.addEventListener('DOMContentLoaded', function() {
        const kodeInput = document.querySelector('input[name="kode_pelanggan"]');
        if (!kodeInput.value) {
            generateKode();
        }
        
        // Tombol generate kode
        kodeInput.insertAdjacentHTML('afterend', `
            <button type="button" class="btn btn-sm btn-outline-secondary mt-1" onclick="generateKode()">
                <i class="fas fa-sync me-1"></i>Generate Kode
            </button>
        `);
    });
</script>
@endpush
@endsection