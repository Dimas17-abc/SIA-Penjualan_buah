@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
                    @csrf
                    
                    <!-- Tambah input hidden untuk opsi redirect -->
                    <input type="hidden" name="redirect_to" id="redirectTo" value="index">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Produk <span class="text-danger">*</span></label>
                                <input type="text" name="kode_produk" 
                                       class="form-control @error('kode_produk') is-invalid @enderror"
                                       value="{{ old('kode_produk') }}" required>
                                @error('kode_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Contoh: APL001, MNG001</small>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="nama_produk" 
                                       class="form-control @error('nama_produk') is-invalid @enderror"
                                       value="{{ old('nama_produk') }}" required>
                                @error('nama_produk')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="kategori_id" 
                                        class="form-control select2 @error('kategori_id') is-invalid @enderror" required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" 
                                        {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                        {{ $kategori->nama_kategori }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Harga Beli <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="harga_beli" 
                                                   class="form-control @error('harga_beli') is-invalid @enderror"
                                                   value="{{ old('harga_beli') }}" min="0" step="1000" required>
                                        </div>
                                        @error('harga_beli')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Harga Jual <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="harga_jual" 
                                                   class="form-control @error('harga_jual') is-invalid @enderror"
                                                   value="{{ old('harga_jual') }}" min="0" step="1000" required>
                                        </div>
                                        @error('harga_jual')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stok <span class="text-danger">*</span></label>
                                        <input type="number" name="stok" 
                                               class="form-control @error('stok') is-invalid @enderror"
                                               value="{{ old('stok', 0) }}" min="0" required>
                                        @error('stok')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                                        <input type="number" name="stok_minimum" 
                                               class="form-control @error('stok_minimum') is-invalid @enderror"
                                               value="{{ old('stok_minimum', 10) }}" min="1" required>
                                        @error('stok_minimum')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Satuan <span class="text-danger">*</span></label>
                                <select name="satuan" class="form-control @error('satuan') is-invalid @enderror" required>
                                    <option value="kg" {{ old('satuan') == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                    <option value="buah" {{ old('satuan') == 'buah' ? 'selected' : '' }}>Buah</option>
                                    <option value="ikat" {{ old('satuan') == 'ikat' ? 'selected' : '' }}>Ikat</option>
                                    <option value="pack" {{ old('satuan') == 'pack' ? 'selected' : '' }}>Pack</option>
                                    <option value="box" {{ old('satuan') == 'box' ? 'selected' : '' }}>Box</option>
                                </select>
                                @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Gambar Produk</label>
                                <input type="file" name="gambar" 
                                       class="form-control @error('gambar') is-invalid @enderror"
                                       accept="image/*">
                                @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maksimal 2MB, format: JPG, PNG, GIF</small>
                            </div>
                            
                            <div class="mb-3">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="aktif" 
                                           id="aktif" checked>
                                    <label class="form-check-label" for="aktif">
                                        Produk Aktif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" rows="3" 
                                          class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi') }}</textarea>
                                @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <div>
                            <!-- Tombol dengan opsi redirect -->
                            <button type="button" class="btn btn-success me-2" id="btnSaveAndGoToKasir">
                                <i class="fas fa-cash-register me-1"></i>Simpan & Ke Kasir
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnSaveOnly">
                                <i class="fas fa-save me-1"></i>Simpan Produk
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .preview-image {
        max-width: 200px;
        max-height: 200px;
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 5px;
        margin-top: 10px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Preview gambar
    document.querySelector('input[name="gambar"]')?.addEventListener('change', function(e) {
        const preview = document.getElementById('imagePreview');
        if (!preview) {
            const previewDiv = document.createElement('div');
            previewDiv.id = 'imagePreview';
            previewDiv.className = 'preview-image';
            this.parentNode.appendChild(previewDiv);
        }
        
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'img-fluid';
                document.getElementById('imagePreview').innerHTML = '';
                document.getElementById('imagePreview').appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });

    // Tombol simpan dan ke kasir
    document.getElementById('btnSaveAndGoToKasir')?.addEventListener('click', function() {
        document.getElementById('redirectTo').value = 'kasir';
        document.getElementById('productForm').submit();
    });

    // Tombol simpan biasa
    document.getElementById('btnSaveOnly')?.addEventListener('click', function() {
        document.getElementById('redirectTo').value = 'index';
        document.getElementById('productForm').submit();
    });
</script>
@endpush
@endsection