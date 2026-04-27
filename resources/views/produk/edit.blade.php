@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="table-container">
            <div class="card-header bg-white py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-edit me-2"></i>Edit Produk: {{ $produk->nama_produk }}
                </h6>
            </div>
            <div class="card-body">
                <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-4">
                            @if($produk->gambar)
                            <div class="mb-3 text-center">
                                <img src="{{ asset('storage/' . $produk->gambar) }}" 
                                     alt="{{ $produk->nama_produk }}" 
                                     class="img-fluid rounded" style="max-height: 200px;">
                                <div class="mt-2">
                                    <a href="#" class="btn btn-sm btn-danger" 
                                       onclick="event.preventDefault(); document.getElementById('remove-image').submit();">
                                        <i class="fas fa-trash me-1"></i>Hapus Gambar
                                    </a>
                                </div>
                            </div>
                            @endif
                            
                            <div class="mb-3">
                                <label class="form-label">Gambar Produk</label>
                                <input type="file" name="gambar" 
                                       class="form-control @error('gambar') is-invalid @enderror"
                                       accept="image/*">
                                @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                            </div>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kode Produk <span class="text-danger">*</span></label>
                                        <input type="text" name="kode_produk" 
                                               class="form-control @error('kode_produk') is-invalid @enderror"
                                               value="{{ old('kode_produk', $produk->kode_produk) }}" required>
                                        @error('kode_produk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                        <select name="kategori_id" 
                                                class="form-control select2 @error('kategori_id') is-invalid @enderror" required>
                                            @foreach($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}" 
                                                {{ old('kategori_id', $produk->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama_kategori }}
                                            </option>
                                            @endforeach
                                        </select>
                                        @error('kategori_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="nama_produk" 
                                       class="form-control @error('nama_produk') is-invalid @enderror"
                                       value="{{ old('nama_produk', $produk->nama_produk) }}" required>
                                @error('nama_produk')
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
                                                   value="{{ old('harga_beli', $produk->harga_beli) }}" min="0" step="1000" required>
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
                                                   value="{{ old('harga_jual', $produk->harga_jual) }}" min="0" step="1000" required>
                                        </div>
                                        @error('harga_jual')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Stok <span class="text-danger">*</span></label>
                                <input type="number" name="stok" 
                                       class="form-control @error('stok') is-invalid @enderror"
                                       value="{{ old('stok', $produk->stok) }}" min="0" required>
                                @error('stok')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Stok Minimum <span class="text-danger">*</span></label>
                                <input type="number" name="stok_minimum" 
                                       class="form-control @error('stok_minimum') is-invalid @enderror"
                                       value="{{ old('stok_minimum', $produk->stok_minimum) }}" min="1" required>
                                @error('stok_minimum')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label">Satuan <span class="text-danger">*</span></label>
                                <select name="satuan" class="form-control @error('satuan') is-invalid @enderror" required>
                                    <option value="kg" {{ old('satuan', $produk->satuan) == 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                                    <option value="buah" {{ old('satuan', $produk->satuan) == 'buah' ? 'selected' : '' }}>Buah</option>
                                    <option value="ikat" {{ old('satuan', $produk->satuan) == 'ikat' ? 'selected' : '' }}>Ikat</option>
                                    <option value="pack" {{ old('satuan', $produk->satuan) == 'pack' ? 'selected' : '' }}>Pack</option>
                                    <option value="box" {{ old('satuan', $produk->satuan) == 'box' ? 'selected' : '' }}>Box</option>
                                </select>
                                @error('satuan')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" rows="3" 
                                  class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="aktif" 
                                   id="aktif" {{ old('aktif', $produk->aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="aktif">
                                Produk Aktif
                            </label>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Update Produk
                        </button>
                    </div>
                </form>
                
                <form id="remove-image" 
                      action="{{ route('produk.update', $produk) }}" 
                      method="POST" class="d-none">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="remove_image" value="1">
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Inisialisasi select2
        $('.select2').select2({
            theme: 'bootstrap-5'
        });
    });
</script>
@endpush
@endsection