@extends('layouts.app')

@section('title', 'Tambah Pelanggan')
@section('page-title', 'Pelanggan')
@section('page-subtitle', 'Tambah Pelanggan Baru')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('pelanggan.index') }}">Pelanggan</a></li>
    <li class="breadcrumb-item active">Tambah Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white border-bottom-0 py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1 fw-bold text-dark">
                            <i class="fas fa-user-plus text-primary me-2"></i>Tambah Pelanggan Baru
                        </h5>
                        <p class="text-muted small mb-0">Tambahkan pelanggan baru ke sistem</p>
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
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <div class="flex-grow-1">
                            <h6 class="mb-1">Terjadi kesalahan!</h6>
                            <ul class="mb-0 ps-3">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
                @endif
                
                <!-- Form -->
                <form action="{{ route('pelanggan.store') }}" method="POST">
                    @csrf
                    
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
                                                   value="{{ old('kode_pelanggan') }}" 
                                                   placeholder="Contoh: PLG001" 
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
                                                   value="{{ old('nama_pelanggan') }}" 
                                                   placeholder="Nama lengkap pelanggan" 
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
                                                <option value="retail" {{ old('tipe') == 'retail' ? 'selected' : '' }}>
                                                    Retail (Eceran)
                                                </option>
                                                <option value="reseller" {{ old('tipe') == 'reseller' ? 'selected' : '' }}>
                                                    Reseller (Penjual Kembali)
                                                </option>
                                                <option value="grosir" {{ old('tipe') == 'grosir' ? 'selected' : '' }}>
                                                    Grosir (Partai Besar)
                                                </option>
                                            </select>
                                            @error('tipe')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                <strong>Retail:</strong> Pembeli perorangan, pembelian kecil<br>
                                                <strong>Reseller:</strong> Menjual kembali produk Anda<br>
                                                <strong>Grosir:</strong> Pembelian dalam jumlah besar
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <!-- Batas Kredit -->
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
                                                   value="{{ old('batas_kredit') }}" 
                                                   min="0" 
                                                   step="1000" 
                                                   placeholder="0">
                                            <span class="input-group-text">IDR</span>
                                            @error('batas_kredit')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="text-muted">
                                            Maksimal piutang yang diperbolehkan. Kosongkan untuk tidak ada batas.
                                            Biarkan 0 untuk tidak mengizinkan piutang.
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
                                                   value="{{ old('email') }}" 
                                                   placeholder="email@contoh.com">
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
                                                   value="{{ old('telepon') }}" 
                                                   placeholder="081234567890">
                                            @error('telepon')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="text-muted">Gunakan format: 08xx atau +62</small>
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
                                                      rows="4" 
                                                      placeholder="Alamat lengkap pelanggan...">{{ old('alamat') }}</textarea>
                                            @error('alamat')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tips & Information -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="alert alert-info">
                                <div class="d-flex">
                                    <i class="fas fa-lightbulb fa-2x me-3"></i>
                                    <div>
                                        <h6 class="fw-bold mb-2">Tips Menambahkan Pelanggan:</h6>
                                        <ul class="mb-0 ps-3">
                                            <li>Gunakan kode yang konsisten (contoh: PLG001, PLG002, dll)</li>
                                            <li>Pastikan email dan telepon valid untuk komunikasi</li>
                                            <li>Untuk pelanggan retail, batas kredit biasanya tidak diperlukan</li>
                                            <li>Pelanggan grosir dan reseller dapat diberikan batas kredit sesuai kebijakan</li>
                                            <li>Data dapat diedit nanti jika diperlukan</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="row">
                        <div class="col-12">
                            <div class="d-flex justify-content-end gap-2">
                                <a href="{{ route('pelanggan.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Batal
                                </a>
                                <button type="reset" class="btn btn-outline-warning">
                                    <i class="fas fa-redo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>Simpan Pelanggan
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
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
    
    .alert-info {
        background-color: #e7f1ff;
        border-color: #b3d7ff;
        color: #004085;
    }
    
    @media (max-width: 768px) {
        .card-header .d-flex {
            flex-direction: column !important;
            text-align: center;
            gap: 1rem;
        }
        
        .alert-info .d-flex {
            flex-direction: column !important;
            text-align: center;
        }
        
        .alert-info .fa-2x {
            margin-bottom: 1rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Generate kode pelanggan otomatis jika kosong
        function generateKodePelanggan() {
            if (!$('#kode_pelanggan').val().trim()) {
                // Anda bisa menambahkan logika untuk generate kode otomatis dari server
                // Contoh sederhana:
                const timestamp = Date.now().toString().slice(-4);
                const random = Math.floor(Math.random() * 100).toString().padStart(2, '0');
                $('#kode_pelanggan').val('PLG' + timestamp + random);
            }
        }
        
        // Generate kode saat fokus meninggalkan field jika masih kosong
        $('#kode_pelanggan').blur(function() {
            if (!$(this).val().trim()) {
                generateKodePelanggan();
            }
        });
        
        // Toggle batas kredit berdasarkan tipe
        function toggleBatasKredit() {
            const tipe = $('#tipe').val();
            if (tipe === 'retail') {
                $('#batas_kredit').prop('disabled', true).val('');
                $('#batas_kredit').closest('.mb-3').find('small').html(
                    'Batas kredit tidak tersedia untuk pelanggan retail'
                );
            } else {
                $('#batas_kredit').prop('disabled', false);
                $('#batas_kredit').closest('.mb-3').find('small').html(
                    'Maksimal piutang yang diperbolehkan. Kosongkan untuk tidak ada batas.<br>' +
                    'Biarkan 0 untuk tidak mengizinkan piutang.'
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
        
        // Validasi form sebelum submit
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
            } else if (nama.length < 2) {
                showError('nama_pelanggan', 'Nama pelanggan minimal 2 karakter');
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
            
            // Validate telepon format if filled
            const telepon = $('#telepon').val().trim();
            if (telepon && !isValidPhone(telepon)) {
                showError('telepon', 'Format telepon tidak valid. Gunakan 08xx atau +62');
                valid = false;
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
    
    function isValidPhone(phone) {
        const re = /^(08|\+62)[0-9]{9,12}$/;
        return re.test(phone);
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
    }
</script>
@endpush
@endsection