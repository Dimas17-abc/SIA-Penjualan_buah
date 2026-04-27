@extends('layouts.app')

@section('title', 'Kasir - Transaksi Baru')
@section('page-title', 'Kasir')
@section('page-subtitle', 'Transaksi Penjualan Baru')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('penjualan.index') }}">Penjualan</a></li>
    <li class="breadcrumb-item active">Transaksi Baru</li>
@endsection

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Informasi Header -->
        <div class="card mb-4">
            <div class="card-body py-3">
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary rounded-circle p-3 me-3">
                                <i class="fas fa-shopping-cart text-white fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Kode Transaksi</h6>
                                <p class="text-muted mb-0 fw-bold">{{ $kodeTransaksi }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-success rounded-circle p-3 me-3">
                                <i class="fas fa-calendar-alt text-white fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Tanggal</h6>
                                <p class="text-muted mb-0">{{ date('d F Y') }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning rounded-circle p-3 me-3">
                                <i class="fas fa-user text-white fa-lg"></i>
                            </div>
                            <div>
                                <h6 class="mb-0">Kasir</h6>
                                <p class="text-muted mb-0">{{ auth()->user()->name }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Daftar Produk -->
            <div class="col-lg-7">
                <!-- Pencarian -->
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0 ps-0" 
                                   id="searchProduct" 
                                   placeholder="Cari produk (nama atau kode)...">
                            <button class="btn btn-outline-secondary" type="button" id="clearSearch">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kategori Produk -->
                <div class="card mb-4">
                    <div class="card-header py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-boxes me-2"></i>Daftar Produk
                        </h6>
                    </div>
                    <div class="card-body">
                        <div class="row g-2" id="productList">
                            <!-- Apel -->
                            <div class="col-12 mb-3">
                                <div class="category-label">
                                    <h6 class="text-primary mb-2 fw-bold">
                                        <i class="fas fa-apple-alt me-1"></i>Apel
                                    </h6>
                                </div>
                                <div class="row g-2">
                                    <!-- Apel Malang -->
                                    <div class="col-md-6">
                                        <div class="product-card card border-hover h-100"
                                             data-id="1"
                                             data-nama="Apel Malang"
                                             data-harga="35000"
                                             data-stok="100"
                                             data-kode="APL001">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="product-icon bg-apple me-3">
                                                        <i class="fas fa-apple-alt text-white"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <h6 class="mb-1 fw-bold">Apel Malang</h6>
                                                            <span class="badge bg-info fs-6">APL001</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <small class="text-muted d-block">Stok: 100 kg</small>
                                                                <small class="text-muted">Satuan: Kg</small>
                                                            </div>
                                                            <h6 class="text-primary mb-0 fw-bold">
                                                                Rp 35.000
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent p-2 border-top">
                                                <button class="btn btn-sm btn-outline-primary w-100 add-to-cart-btn">
                                                    <i class="fas fa-plus me-1"></i>Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Apel Fuji -->
                                    <div class="col-md-6">
                                        <div class="product-card card border-hover h-100"
                                             data-id="2"
                                             data-nama="Apel Fuji"
                                             data-harga="60000"
                                             data-stok="50"
                                             data-kode="APL002">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="product-icon bg-apple-fuji me-3">
                                                        <i class="fas fa-apple-alt text-white"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <h6 class="mb-1 fw-bold">Apel Fuji</h6>
                                                            <span class="badge bg-info fs-6">APL002</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <small class="text-muted d-block">Stok: 50 kg</small>
                                                                <small class="text-muted">Satuan: Kg</small>
                                                            </div>
                                                            <h6 class="text-primary mb-0 fw-bold">
                                                                Rp 60.000
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent p-2 border-top">
                                                <button class="btn btn-sm btn-outline-primary w-100 add-to-cart-btn">
                                                    <i class="fas fa-plus me-1"></i>Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Mangga -->
                            <div class="col-12 mb-3">
                                <div class="category-label">
                                    <h6 class="text-success mb-2 fw-bold">
                                        <i class="fas fa-leaf me-1"></i>Mangga
                                    </h6>
                                </div>
                                <div class="row g-2">
                                    <!-- Mangga Harum Manis -->
                                    <div class="col-md-6">
                                        <div class="product-card card border-hover h-100"
                                             data-id="3"
                                             data-nama="Mangga Harum Manis"
                                             data-harga="30000"
                                             data-stok="80"
                                             data-kode="MNG001">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="product-icon bg-mango me-3">
                                                        <i class="fas fa-leaf text-white"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <h6 class="mb-1 fw-bold">Mangga Harum Manis</h6>
                                                            <span class="badge bg-info fs-6">MNG001</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <small class="text-muted d-block">Stok: 80 kg</small>
                                                                <small class="text-muted">Satuan: Kg</small>
                                                            </div>
                                                            <h6 class="text-primary mb-0 fw-bold">
                                                                Rp 30.000
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent p-2 border-top">
                                                <button class="btn btn-sm btn-outline-primary w-100 add-to-cart-btn">
                                                    <i class="fas fa-plus me-1"></i>Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Jeruk -->
                            <div class="col-12 mb-3">
                                <div class="category-label">
                                    <h6 class="text-warning mb-2 fw-bold">
                                        <i class="fas fa-lemon me-1"></i>Jeruk
                                    </h6>
                                </div>
                                <div class="row g-2">
                                    <!-- Jeruk Medan -->
                                    <div class="col-md-6">
                                        <div class="product-card card border-hover h-100"
                                             data-id="4"
                                             data-nama="Jeruk Medan"
                                             data-harga="25000"
                                             data-stok="120"
                                             data-kode="JRK001">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="product-icon bg-orange me-3">
                                                        <i class="fas fa-lemon text-white"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <h6 class="mb-1 fw-bold">Jeruk Medan</h6>
                                                            <span class="badge bg-info fs-6">JRK001</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <small class="text-muted d-block">Stok: 120 kg</small>
                                                                <small class="text-muted">Satuan: Kg</small>
                                                            </div>
                                                            <h6 class="text-primary mb-0 fw-bold">
                                                                Rp 25.000
                                                            </h6>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-transparent p-2 border-top">
                                                <button class="btn btn-sm btn-outline-primary w-100 add-to-cart-btn">
                                                    <i class="fas fa-plus me-1"></i>Tambah
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Keranjang Belanja -->
                <div class="card">
                    <div class="card-header py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-shopping-basket me-2"></i>Keranjang Belanja
                            </h6>
                            <span class="badge bg-primary" id="cartCount">0 Item</span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm" id="cartTable">
                                <thead>
                                    <tr class="table-light">
                                        <th width="40%">Produk</th>
                                        <th width="15%" class="text-center">Harga</th>
                                        <th width="20%" class="text-center">Jumlah</th>
                                        <th width="15%" class="text-center">Subtotal</th>
                                        <th width="10%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="cartItems">
                                    <!-- Items akan ditambahkan disini -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="empty-cart text-center py-5" id="emptyCart">
                            <div class="empty-state">
                                <i class="fas fa-shopping-basket fa-3x text-muted mb-3 opacity-50"></i>
                                <h6 class="text-muted mb-2">Keranjang Kosong</h6>
                                <p class="text-muted small">Pilih produk untuk memulai transaksi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Pembayaran -->
            <div class="col-lg-5">
                <!-- Informasi Transaksi -->
                <form action="{{ route('penjualan.store') }}" method="POST" id="transactionForm">
                    @csrf
                    
                    <div class="card mb-4">
                        <div class="card-header py-3">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-receipt me-2"></i>Informasi Transaksi
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control form-control-sm" 
                                           value="{{ date('Y-m-d') }}" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Waktu</label>
                                    <input type="time" class="form-control form-control-sm bg-light" 
                                           value="{{ date('H:i') }}" readonly>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Pelanggan</label>
                                    <select name="pelanggan_id" class="form-select form-select-sm">
                                        <option value="">Umum</option>
                                        <option value="1">John Doe (CUST001)</option>
                                        <option value="2">Jane Smith (CUST002)</option>
                                        <option value="3">PT. Buah Segar (CUST003)</option>
                                    </select>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label small fw-bold">Catatan</label>
                                    <textarea name="catatan" class="form-control form-control-sm" rows="2" 
                                              placeholder="Catatan tambahan..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Pembayaran -->
                    <div class="card mb-4">
                        <div class="card-header py-3">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-credit-card me-2"></i>Pembayaran
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold mb-2">Jenis Pembayaran</label>
                                <div class="row g-2">
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" 
                                               value="tunai" id="tunai" checked autocomplete="off">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="tunai">
                                            <i class="fas fa-money-bill-wave me-1"></i>Tunai
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" 
                                               value="transfer" id="transfer" autocomplete="off">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="transfer">
                                            <i class="fas fa-university me-1"></i>Transfer
                                        </label>
                                    </div>
                                    <div class="col-4">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" 
                                               value="kredit" id="kredit" autocomplete="off">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="kredit">
                                            <i class="fas fa-clock me-1"></i>Kredit
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mb-3 payment-field" id="dueDateField" style="display: none;">
                                <label class="form-label small fw-bold">Jatuh Tempo</label>
                                <div class="input-group input-group-sm">
                                    <input type="number" name="jatuh_tempo" class="form-control" 
                                           min="1" value="30">
                                    <span class="input-group-text">hari</span>
                                </div>
                            </div>
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Diskon Transaksi</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="diskon" class="form-control" 
                                               id="transactionDiscount" min="0" value="0">
                                    </div>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Pajak</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="pajak" class="form-control" 
                                               id="transactionTax" min="0" value="0">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="payment-field mt-3" id="cashField">
                                <label class="form-label small fw-bold">Uang Dibayar</label>
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="uang_dibayar" class="form-control" 
                                           id="cashPaid" min="0" value="0">
                                </div>
                                <div class="mt-2 text-end">
                                    <small class="text-muted">Kembalian: <span id="changeAmount" class="fw-bold">Rp 0</span></small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Ringkasan -->
                    <div class="card">
                        <div class="card-header py-3">
                            <h6 class="mb-0 fw-bold">
                                <i class="fas fa-calculator me-2"></i>Ringkasan Pembayaran
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="summary-item d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Total Item</span>
                                <span id="totalItems">0</span>
                            </div>
                            
                            <div class="summary-item d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Subtotal</span>
                                <span id="subtotalAmount">Rp 0</span>
                            </div>
                            
                            <div class="summary-item d-flex justify-content-between mb-2 small">
                                <span class="text-muted">Diskon</span>
                                <span id="discountAmount">Rp 0</span>
                            </div>
                            
                            <div class="summary-item d-flex justify-content-between mb-3 small">
                                <span class="text-muted">Pajak</span>
                                <span id="taxAmount">Rp 0</span>
                            </div>
                            
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 fw-bold">Total Bayar</h6>
                                    <h5 class="text-primary mb-0 fw-bold" id="grandTotalAmount">Rp 0</h5>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm py-2" id="submitBtn">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Simpan Transaksi
                                    </button>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-outline-secondary btn-sm flex-grow-1" onclick="clearCart()">
                                            <i class="fas fa-redo me-1"></i>Reset
                                        </button>
                                        <a href="{{ route('penjualan.index') }}" class="btn btn-outline-danger btn-sm flex-grow-1">
                                            <i class="fas fa-times me-1"></i>Batal
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hidden Inputs -->
                    <input type="hidden" name="produk_id[]" id="productIds">
                    <input type="hidden" name="harga[]" id="productPrices">
                    <input type="hidden" name="jumlah[]" id="productQuantities">
                    <input type="hidden" name="diskon_item[]" id="productDiscounts">
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* General font size reduction */
    body {
        font-size: 0.9rem;
    }
    
    h6 {
        font-size: 0.95rem;
    }
    
    .small {
        font-size: 0.85rem;
    }
    
    /* Product cards */
    .product-card {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 1px solid #e0e0e0;
        border-radius: 8px;
        height: 100%;
        margin-bottom: 0;
    }
    
    .product-card:hover {
        border-color: var(--primary-color);
        box-shadow: 0 2px 8px rgba(26, 35, 126, 0.15);
    }
    
    .product-icon {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    
    .bg-apple {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
    }
    
    .bg-apple-fuji {
        background: linear-gradient(135deg, #ff6b6b 0%, #ee5a52 100%);
    }
    
    .bg-mango {
        background: linear-gradient(135deg, #fdcb6e 0%, #e17055 100%);
    }
    
    .bg-orange {
        background: linear-gradient(135deg, #ffa502 0%, #ff7f00 100%);
    }
    
    .category-label {
        border-bottom: 2px solid #f0f0f0;
        margin-bottom: 10px;
        padding-bottom: 5px;
    }
    
    .border-hover {
        border: 1px solid transparent;
        transition: border-color 0.2s;
    }
    
    .border-hover:hover {
        border-color: var(--primary-color);
    }
    
    /* Cart table */
    .cart-item {
        transition: all 0.2s;
    }
    
    .cart-item:hover {
        background-color: rgba(26, 35, 126, 0.03);
    }
    
    .qty-control {
        width: 100px;
        margin: 0 auto;
    }
    
    .qty-control .btn {
        padding: 0.15rem 0.3rem;
        width: 28px;
        font-size: 0.75rem;
    }
    
    .qty-control input {
        text-align: center;
        border-left: 0;
        border-right: 0;
        width: 44px;
        padding: 0.15rem;
        font-size: 0.85rem;
    }
    
    /* Summary items */
    .summary-item {
        padding: 0.4rem 0;
        border-bottom: 1px solid #f5f5f5;
    }
    
    .summary-item:last-child {
        border-bottom: none;
    }
    
    /* Buttons */
    .btn-check:checked + .btn-outline-primary {
        background: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    .btn-outline-primary.btn-sm {
        font-size: 0.8rem;
    }
    
    /* Empty cart */
    .empty-state {
        opacity: 0.6;
    }
    
    #emptyCart {
        display: none;
    }
    
    .cart-table tbody:empty ~ #emptyCart {
        display: block;
    }
    
    /* Payment fields */
    .payment-field {
        display: none;
    }
    
    /* Badges */
    .badge {
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
    }
    
    /* Card headers */
    .card-header {
        padding: 0.75rem 1rem;
    }
    
    .card-body {
        padding: 1rem;
    }
    
    /* Input groups */
    .input-group-sm {
        font-size: 0.85rem;
    }
    
    .input-group-text {
        font-size: 0.85rem;
    }
    
    /* Table */
    .table-sm th,
    .table-sm td {
        padding: 0.5rem;
        font-size: 0.85rem;
    }
    
    /* Product card footer button */
    .product-card .add-to-cart-btn {
        opacity: 0;
        transition: opacity 0.2s;
        font-size: 0.8rem;
        padding: 0.25rem;
    }
    
    .product-card:hover .add-to-cart-btn {
        opacity: 1;
    }
    
    /* Header info circles */
    .rounded-circle {
        width: 50px;
        height: 50px;
    }
</style>
@endpush

@push('scripts')
<script>
    // Data dan state
    let cart = [];
    
    // Inisialisasi
    $(document).ready(function() {
        // Pilih pembayaran awal
        togglePaymentFields('tunai');
        
        // Search produk
        $('#searchProduct').on('keyup', function() {
            const term = $(this).val().toLowerCase();
            $('#productList .product-card').each(function() {
                const name = $(this).data('nama').toLowerCase();
                const code = $(this).data('kode').toLowerCase();
                $(this).closest('.col-md-6').toggle(name.includes(term) || code.includes(term));
            });
        });
        
        // Clear search
        $('#clearSearch').on('click', function() {
            $('#searchProduct').val('');
            $('#productList .col-md-6').show();
        });
        
        // Tambah ke keranjang
        $('.add-to-cart-btn').on('click', function(e) {
            e.stopPropagation();
            const card = $(this).closest('.product-card');
            addToCart(card);
        });
        
        // Klik kartu produk
        $('.product-card').on('click', function(e) {
            if (!$(e.target).closest('.add-to-cart-btn').length && 
                !$(e.target).closest('.btn').length) {
                addToCart($(this));
            }
        });
        
        // Jenis pembayaran
        $('input[name="jenis_pembayaran"]').on('change', function() {
            togglePaymentFields($(this).val());
        });
        
        // Update uang dibayar otomatis
        $('#cashPaid').on('input', function() {
            updateChange();
        });
        
        // Update diskon dan pajak
        $('#transactionDiscount, #transactionTax').on('input', function() {
            updateSummary();
        });
        
        // Update cart awalnya
        updateCart();
    });
    
    // Fungsi utama
    function addToCart(card) {
        const product = {
            id: card.data('id'),
            name: card.data('nama'),
            price: card.data('harga'),
            stock: card.data('stok'),
            code: card.data('kode')
        };
        
        const existing = cart.find(item => item.id === product.id);
        
        if (existing) {
            if (existing.quantity < product.stock) {
                existing.quantity++;
            } else {
                showToast('error', 'Stok tidak mencukupi!');
                return;
            }
        } else {
            if (product.stock > 0) {
                cart.push({
                    ...product,
                    quantity: 1,
                    discount: 0
                });
            } else {
                showToast('error', 'Stok produk habis!');
                return;
            }
        }
        
        updateCart();
        showToast('success', `${product.name} ditambahkan ke keranjang`);
        
        // Animasi
        card.addClass('selected');
        setTimeout(() => card.removeClass('selected'), 300);
    }
    
    function updateCart() {
        const cartItems = $('#cartItems');
        const cartCount = $('#cartCount');
        const emptyCart = $('#emptyCart');
        const totalItems = $('#totalItems');
        
        cartItems.empty();
        
        if (cart.length === 0) {
            emptyCart.show();
            cartCount.text('0 Item');
            totalItems.text('0');
        } else {
            emptyCart.hide();
            cartCount.text(cart.length + ' Item');
            
            let itemCount = 0;
            
            cart.forEach((item, index) => {
                itemCount += item.quantity;
                const subtotal = (item.price * item.quantity) - item.discount;
                
                cartItems.append(`
                    <tr class="cart-item">
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="me-2">
                                    <span class="badge bg-info">${item.code}</span>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">${item.name}</h6>
                                    <small class="text-muted">Rp ${formatNumber(item.price)}/kg</small>
                                </div>
                            </div>
                        </td>
                        <td class="align-middle text-center">
                            <span class="fw-bold">Rp ${formatNumber(item.price)}</span>
                        </td>
                        <td class="align-middle text-center">
                            <div class="input-group input-group-sm qty-control">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="changeQuantity(${index}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control" 
                                       value="${item.quantity}" min="1" max="${item.stock}"
                                       onchange="updateQuantity(${index}, this.value)">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="changeQuantity(${index}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </td>
                        <td class="align-middle text-center fw-bold">
                            Rp ${formatNumber(subtotal)}
                        </td>
                        <td class="align-middle text-center">
                            <button class="btn btn-danger btn-sm" 
                                    onclick="removeFromCart(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
            
            totalItems.text(itemCount);
        }
        
        updateSummary();
    }
    
    function updateSummary() {
        const subtotal = getSubtotal();
        const discount = parseFloat($('#transactionDiscount').val()) || 0;
        const tax = parseFloat($('#transactionTax').val()) || 0;
        const grandTotal = subtotal - discount + tax;
        const cashPaid = parseFloat($('#cashPaid').val()) || 0;
        const change = cashPaid - grandTotal;
        
        $('#subtotalAmount').text('Rp ' + formatNumber(subtotal));
        $('#discountAmount').text('Rp ' + formatNumber(discount));
        $('#taxAmount').text('Rp ' + formatNumber(tax));
        $('#grandTotalAmount').text('Rp ' + formatNumber(grandTotal));
        $('#changeAmount').text('Rp ' + formatNumber(change > 0 ? change : 0));
        
        // Auto-set cash paid if tunai
        if ($('#tunai').is(':checked') && cashPaid === 0 && grandTotal > 0) {
            $('#cashPaid').val(grandTotal);
            updateChange();
        }
        
        updateFormInputs();
    }
    
    function getSubtotal() {
        return cart.reduce((total, item) => {
            return total + (item.price * item.quantity) - item.discount;
        }, 0);
    }
    
    function changeQuantity(index, delta) {
        const item = cart[index];
        const newQty = item.quantity + delta;
        
        if (newQty >= 1 && newQty <= item.stock) {
            item.quantity = newQty;
            updateCart();
        }
    }
    
    function updateQuantity(index, value) {
        const item = cart[index];
        const newQty = parseInt(value);
        
        if (newQty >= 1 && newQty <= item.stock) {
            item.quantity = newQty;
            updateCart();
        } else {
            showToast('error', 'Jumlah tidak valid!');
        }
    }
    
    function removeFromCart(index) {
        cart.splice(index, 1);
        updateCart();
        showToast('info', 'Produk dihapus dari keranjang');
    }
    
    function clearCart() {
        if (cart.length > 0 && confirm('Hapus semua item dari keranjang?')) {
            cart = [];
            updateCart();
        }
    }
    
    function togglePaymentFields(method) {
        $('.payment-field').hide();
        
        if (method === 'kredit') {
            $('#dueDateField').show();
            $('#cashField').hide();
            $('#cashPaid').val(0);
        } else {
            $('#cashField').show();
            const subtotal = getSubtotal();
            const discount = parseFloat($('#transactionDiscount').val()) || 0;
            const tax = parseFloat($('#transactionTax').val()) || 0;
            const grandTotal = subtotal - discount + tax;
            
            if (method === 'tunai') {
                $('#cashPaid').val(grandTotal);
            }
        }
        
        updateChange();
    }
    
    function updateChange() {
        const paid = parseFloat($('#cashPaid').val()) || 0;
        const subtotal = getSubtotal();
        const discount = parseFloat($('#transactionDiscount').val()) || 0;
        const tax = parseFloat($('#transactionTax').val()) || 0;
        const grandTotal = subtotal - discount + tax;
        const change = paid - grandTotal;
        
        $('#changeAmount').text('Rp ' + formatNumber(change > 0 ? change : 0));
    }
    
    function updateFormInputs() {
        $('#productIds').val(cart.map(item => item.id).join(','));
        $('#productPrices').val(cart.map(item => item.price).join(','));
        $('#productQuantities').val(cart.map(item => item.quantity).join(','));
        $('#productDiscounts').val(cart.map(item => item.discount).join(','));
    }
    
    // Helper functions
    function formatNumber(num) {
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    function showToast(type, message) {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
        
        Toast.fire({
            icon: type,
            title: message
        });
    }
    
    // Validasi form
    $('#transactionForm').on('submit', function(e) {
        if (cart.length === 0) {
            e.preventDefault();
            showToast('error', 'Keranjang belanja kosong!');
            return false;
        }
        
        const method = $('input[name="jenis_pembayaran"]:checked').val();
        const paid = parseFloat($('#cashPaid').val()) || 0;
        const subtotal = getSubtotal();
        const discount = parseFloat($('#transactionDiscount').val()) || 0;
        const tax = parseFloat($('#transactionTax').val()) || 0;
        const grandTotal = subtotal - discount + tax;
        
        if (method === 'tunai' && paid < grandTotal) {
            e.preventDefault();
            showToast('error', 'Uang dibayar kurang dari total!');
            return false;
        }
        
        // Update form data terakhir
        updateFormInputs();
        
        // Tampilkan loading
        $('#submitBtn').html('<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...');
        $('#submitBtn').prop('disabled', true);
    });
</script>
@endpush
@endsection