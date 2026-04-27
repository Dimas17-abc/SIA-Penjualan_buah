@extends('layouts.app')

@section('title', 'Edit Pelanggan')
@section('page-title', 'Pelanggan')
@section('page-subtitle', 'Edit Pelanggan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
    <li class="breadcrumb-item active">Edit: {{ $pelanggan->nama_pelanggan }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-edit text-primary me-2"></i>Edit Pelanggan
                        </h5>
                        <p class="text-muted small mb-0">Ubah data pelanggan {{ $pelanggan->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Kembali
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Alerts -->
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div class="flex-grow-1">{{ session('error') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif
                
                <!-- Form -->
                <form action="{{ route('pelanggan.update', $pelanggan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="card border h-100">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0 fw-semibold">
                                        <i class="fas fa-id-card me-2"></i>Informasi Dasar
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Kode Pelanggan -->
                                    <div class="mb-3">
                                        <label for="kode_pelanggan" class="form-label fw-semibold">
                                            Kode Pelanggan <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-hashtag"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control @error('kode_pelanggan') is-invalid @enderror" 
                                                   id="kode_pelanggan" 
                                                   name="kode_pelanggan" 
                                                   value="{{ old('kode_pelanggan', $pelanggan->kode_pelanggan) }}" 
                                                   required>
                                            @error('kode_pelanggan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="text-muted">Kode unik untuk identifikasi pelanggan</small>
                                    </div>
                                    
                                    <!-- Nama Pelanggan -->
                                    <div class="mb-3">
                                        <label for="nama_pelanggan" class="form-label fw-semibold">
                                            Nama Pelanggan <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control @error('nama_pelanggan') is-invalid @enderror" 
                                                   id="nama_pelanggan" 
                                                   name="nama_pelanggan" 
                                                   value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" 
                                                   required>
                                            @error('nama_pelanggan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Tipe Pelanggan -->
                                    <div class="mb-3">
                                        <label for="tipe" class="form-label fw-semibold">
                                            Tipe Pelanggan <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-tag"></i>
                                            </span>
                                            <select class="form-select @error('tipe') is-invalid @enderror" 
                                                    id="tipe" 
                                                    name="tipe" 
                                                    required>
                                                <option value="">Pilih Tipe Pelanggan</option>
                                                <option value="retail" {{ old('tipe', $pelanggan->tipe) == 'retail' ? 'selected' : '' }}>
                                                    Retail (Eceran)
                                                </option>
                                                <option value="reseller" {{ old('tipe', $pelanggan->tipe) == 'reseller' ? 'selected' : '' }}>
                                                    Reseller (Penjual Kembali)
                                                </option>
                                                <option value="grosir" {{ old('tipe', $pelanggan->tipe) == 'grosir' ? 'selected' : '' }}>
                                                    Grosir (Partai Besar)
                                                </option>
                                            </select>
                                            @error('tipe')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Batas Kredit (hanya untuk grosir dan reseller) -->
                                    <div class="mb-3">
                                        <label for="batas_kredit" class="form-label fw-semibold">
                                            Batas Kredit
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-credit-card"></i>
                                            </span>
                                            <input type="number" 
                                                   class="form-control @error('batas_kredit') is-invalid @enderror" 
                                                   id="batas_kredit" 
                                                   name="batas_kredit" 
                                                   value="{{ old('batas_kredit', $pelanggan->batas_kredit) }}" 
                                                   min="0" 
                                                   step="1000">
                                            <span class="input-group-text">IDR</span>
                                            @error('batas_kredit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="text-muted">
                                            Maksimal piutang yang diperbolehkan. Kosongkan untuk tidak ada batas.
                                            <br>
                                            <span class="text-warning">
                                                Saat ini piutang: Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}
                                            </span>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <div class="card border h-100">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0 fw-semibold">
                                        <i class="fas fa-address-book me-2"></i>Kontak & Alamat
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label for="email" class="form-label fw-semibold">
                                            Email
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-envelope"></i>
                                            </span>
                                            <input type="email" 
                                                   class="form-control @error('email') is-invalid @enderror" 
                                                   id="email" 
                                                   name="email" 
                                                   value="{{ old('email', $pelanggan->email) }}">
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Telepon -->
                                    <div class="mb-3">
                                        <label for="telepon" class="form-label fw-semibold">
                                            No. Telepon
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                <i class="fas fa-phone"></i>
                                            </span>
                                            <input type="text" 
                                                   class="form-control @error('telepon') is-invalid @enderror" 
                                                   id="telepon" 
                                                   name="telepon" 
                                                   value="{{ old('telepon', $pelanggan->telepon) }}">
                                            @error('telepon')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    <!-- Alamat -->
                                    <div class="mb-3">
                                        <label for="alamat" class="form-label fw-semibold">
                                            Alamat
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light align-items-start pt-3">
                                                <i class="fas fa-map-marker-alt"></i>
                                            </span>
                                            <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                                      id="alamat" 
                                                      name="alamat" 
                                                      rows="4">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                                            @error('alamat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Informasi Tambahan -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0 fw-semibold">
                                        <i class="fas fa-info-circle me-2"></i>Informasi Tambahan
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4 mb-3">
                                            <div class="border rounded p-3 text-center bg-light">
                                                <div class="text-muted small mb-1">Total Transaksi</div>
                                                <h4 class="fw-bold text-primary mb-0">{{ $pelanggan->penjualans_count ?? $pelanggan->penjualans->count() }}</h4>
                                                <div class="text-muted small">kali pembelian</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="border rounded p-3 text-center bg-light">
                                                <div class="text-muted small mb-1">Saldo Piutang</div>
                                                <h4 class="fw-bold {{ $pelanggan->saldo_piutang > 0 ? 'text-warning' : 'text-success' }} mb-0">
                                                    Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}
                                                </h4>
                                                <div class="text-muted small">{{ $pelanggan->saldo_piutang > 0 ? 'Belum Lunas' : 'Lunas' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <div class="border rounded p-3 text-center bg-light">
                                                <div class="text-muted small mb-1">Terakhir Diubah</div>
                                                <h6 class="fw-bold text-dark mb-1">{{ $pelanggan->updated_at->format('d/m/Y') }}</h6>
                                                <div class="text-muted small">{{ $pelanggan->updated_at->format('H:i') }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <button type="button" class="btn btn-outline-danger" onclick="confirmDelete()">
                                        <i class="fas fa-trash-alt me-1"></i>Hapus Pelanggan
                                    </button>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-1"></i>Batal
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="avatar-lg mx-auto mb-3 bg-danger bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                        <i class="fas fa-trash-alt fa-2x text-danger"></i>
                    </div>
                    <h5 class="fw-bold">Hapus Pelanggan?</h5>
                    <p class="text-muted mb-0">
                        Apakah Anda yakin ingin menghapus pelanggan ini?
                    </p>
                    <div class="alert alert-warning mt-3">
                        <div class="d-flex">
                            <i class="fas fa-exclamation-circle me-2 mt-1"></i>
                            <div>
                                <small>
                                    <strong>Perhatian:</strong> Data yang sudah dihapus tidak dapat dikembalikan.
                                    @if($pelanggan->penjualans()->exists())
                                    <br>Pelanggan ini memiliki riwayat transaksi dan tidak dapat dihapus.
                                    @endif
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Batal
                </button>
                @if(!$pelanggan->penjualans()->exists())
                <form action="{{ route('pelanggan.destroy', $pelanggan) }}" method="POST" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt me-1"></i>Ya, Hapus
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    }
    
    .card-header.bg-light {
        background-color: #f8f9fa !important;
    }
    
    .input-group-text {
        min-width: 45px;
        justify-content: center;
    }
    
    .avatar-lg {
        width: 80px;
        height: 80px;
    }
    
    /* Styling untuk stat boxes */
    .border.rounded {
        border: 1px solid #dee2e6 !important;
    }
    
    .border.rounded:hover {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: box-shadow 0.2s;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column !important;
            text-align: center;
            gap: 1rem;
        }
        
        .d-flex.justify-content-between {
            flex-direction: column !important;
            gap: 1rem;
        }
        
        .d-flex.justify-content-between > div {
            width: 100%;
            justify-content: center !important;
        }
        
        .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Show/hide batas kredit berdasarkan tipe
        function toggleBatasKredit() {
            var tipe = $('#tipe').val();
            if (tipe === 'retail') {
                $('#batas_kredit').prop('disabled', true).val('');
                $('#batas_kredit').closest('.mb-3').find('small').html(
                    'Batas kredit tidak tersedia untuk pelanggan retail'
                );
            } else {
                $('#batas_kredit').prop('disabled', false);
                $('#batas_kredit').closest('.mb-3').find('small').html(
                    'Maksimal piutang yang diperbolehkan. Kosongkan untuk tidak ada batas.<br>' +
                    '<span class="text-warning">Saat ini piutang: Rp {{ number_format($pelanggan->saldo_piutang, 0, ',', '.') }}</span>'
                );
            }
        }
        
        // Initialize on page load
        toggleBatasKredit();
        
        // Change event
        $('#tipe').change(function() {
            toggleBatasKredit();
        });
        
        // Format telepon input
        $('#telepon').on('input', function() {
            this.value = this.value.replace(/[^0-9+]/g, '');
        });
        
        // Format batas kredit
        $('#batas_kredit').on('input', function() {
            if (this.value.length > 12) {
                this.value = this.value.slice(0, 12);
            }
        });
        
        // Form validation before submit
        $('form').submit(function(e) {
            let valid = true;
            
            // Clear previous errors
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            
            // Validate kode pelanggan
            const kode = $('#kode_pelanggan').val().trim();
            if (!kode) {
                showError('kode_pelanggan', 'Kode pelanggan wajib diisi');
                valid = false;
            } else if (kode.length > 20) {
                showError('kode_pelanggan', 'Kode pelanggan maksimal 20 karakter');
                valid = false;
            }
            
            // Validate nama pelanggan
            const nama = $('#nama_pelanggan').val().trim();
            if (!nama) {
                showError('nama_pelanggan', 'Nama pelanggan wajib diisi');
                valid = false;
            }
            
            // Validate tipe
            if (!$('#tipe').val()) {
                showError('tipe', 'Tipe pelanggan wajib dipilih');
                valid = false;
            }
            
            // Validate email format if filled
            const email = $('#email').val().trim();
            if (email && !isValidEmail(email)) {
                showError('email', 'Format email tidak valid');
                valid = false;
            }
            
            // Validate batas kredit for non-retail
            if ($('#tipe').val() !== 'retail') {
                const batasKredit = $('#batas_kredit').val();
                if (batasKredit && (parseFloat(batasKredit) < 0)) {
                    showError('batas_kredit', 'Batas kredit tidak boleh negatif');
                    valid = false;
                }
            }
            
            if (!valid) {
                e.preventDefault();
                // Scroll to first error
                $('.is-invalid').first().focus();
                showAlert('Harap periksa kembali form yang diisi', 'danger');
            }
        });
    });
    
    function showError(fieldId, message) {
        const element = $('#' + fieldId);
        element.addClass('is-invalid');
        element.after('<div class="invalid-feedback">' + message + '</div>');
    }
    
    function isValidEmail(email) {
        const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return re.test(email);
    }
    
    function showAlert(message, type = 'danger') {
        // Remove existing alert
        $('.alert-dismissible').remove();
        
        const alertClass = type === 'danger' ? 'alert-danger' : 'alert-success';
        const icon = type === 'danger' ? 'exclamation-triangle' : 'check-circle';
        
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-${icon} me-2"></i>
                    <div class="flex-grow-1">${message}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        `;
        
        $('.card-body').prepend(alertHtml);
        
        // Auto hide after 5 seconds
        setTimeout(function() {
            $('.alert-dismissible').alert('close');
        }, 5000);
    }
    
    function confirmDelete() {
        $('#deleteModal').modal('show');
    }
</script>
@endpush
@endsection