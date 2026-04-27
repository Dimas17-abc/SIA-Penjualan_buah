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
                <!-- Pencarian & Tombol Tambah -->
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row g-2">
                            <div class="col-md-9">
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
                            <div class="col-md-3">
                                <a href="{{ route('produk.create') }}" class="btn btn-primary w-100">
                                    <i class="fas fa-plus me-1"></i>Tambah Produk
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Daftar Produk -->
                <div class="card mb-4">
                    <div class="card-header py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fas fa-boxes me-2"></i>Daftar Produk
                            <small class="text-muted ms-2">({{ $produks->count() }} produk tersedia)</small>
                        </h6>
                    </div>
                    <div class="card-body">
                        <!-- Scrollable container -->
                        <div class="product-list-container" style="max-height: 400px; overflow-y: auto;">
                            <div class="row g-2" id="productList">
                                @if($produks->count() > 0)
                                    @foreach($produks as $product)
                                    <div class="col-md-6 mb-3">
                                        <div class="product-card card border-hover h-100"
                                             data-id="{{ $product->id }}"
                                             data-nama="{{ $product->nama_produk }}"
                                             data-harga="{{ $product->harga_jual }}"
                                             data-stok="{{ $product->stok }}"
                                             data-kode="{{ $product->kode_produk }}"
                                             data-satuan="{{ $product->satuan }}">
                                            <div class="card-body p-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="product-icon bg-primary me-3">
                                                        <i class="fas fa-box text-white"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <h6 class="mb-1 fw-bold">{{ $product->nama_produk }}</h6>
                                                            <span class="badge bg-info fs-6">{{ $product->kode_produk }}</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <small class="text-muted d-block">
                                                                    Stok: <span class="fw-bold">{{ $product->stok }} {{ $product->satuan }}</span>
                                                                </small>
                                                                <small class="text-muted">
                                                                    @if($product->kategori)
                                                                        Kategori: {{ $product->kategori->nama_kategori }}
                                                                    @endif
                                                                </small>
                                                            </div>
                                                            <h6 class="text-primary mb-0 fw-bold">
                                                                Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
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
                                    @endforeach
                                @else
                                <div class="col-12 text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-box-open fa-3x text-muted mb-3 opacity-50"></i>
                                        <h6 class="text-muted mb-2">Belum ada produk</h6>
                                        <p class="text-muted small">Tambahkan produk terlebih dahulu untuk mulai berjualan</p>
                                        <a href="{{ route('produk.create') }}" class="btn btn-primary btn-sm mt-2">
                                            <i class="fas fa-plus me-1"></i>Tambah Produk
                                        </a>
                                    </div>
                                </div>
                                @endif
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
                                        <th width="35%">Produk</th>
                                        <th width="15%" class="text-center">Harga</th>
                                        <th width="25%" class="text-center">Jumlah</th>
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
                                    <select name="pelanggan_id" class="form-select form-select-sm" id="customerSelect">
                                        <option value="">Umum</option>
                                        @foreach($pelanggans as $customer)
                                        <option value="{{ $customer->id }}">{{ $customer->nama }} ({{ $customer->kode_pelanggan }})</option>
                                        @endforeach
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
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" 
                                               value="tunai" id="tunai" checked autocomplete="off">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="tunai">
                                            <i class="fas fa-money-bill-wave me-1"></i>Tunai
                                        </label>
                                    </div>
                                    <div class="col-6">
                                        <input type="radio" class="btn-check" name="jenis_pembayaran" 
                                               value="kredit" id="kredit" autocomplete="off">
                                        <label class="btn btn-outline-primary btn-sm w-100 py-2" for="kredit">
                                            <i class="fas fa-clock me-1"></i>Kredit
                                        </label>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Field khusus kredit -->
                            <div class="credit-fields" id="creditFields" style="display: none;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Jatuh Tempo</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" name="jatuh_tempo" class="form-control" 
                                                   id="dueDate" min="1" max="365" value="30">
                                            <span class="input-group-text">hari</span>
                                        </div>
                                        <small class="text-muted">Estimasi jatuh tempo: <span id="dueDateEstimation">30 hari dari sekarang</span></small>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Uang Muka (DP)</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">Rp</span>
                                            <input type="number" name="uang_dibayar" class="form-control" 
                                                   id="downPayment" min="0" value="0" 
                                                   oninput="updateCreditSummary()">
                                        </div>
                                        <small class="text-muted">Sisa yang harus dibayar: <span id="remainingBalance">Rp 0</span></small>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <div class="alert alert-warning alert-sm py-2 mb-0">
                                        <i class="fas fa-exclamation-triangle me-2"></i>
                                        Transaksi kredit akan dicatat sebagai piutang
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Field khusus tunai -->
                            <div class="cash-fields" id="cashFields">
                                <div class="row g-3 mt-3">
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Diskon Member</label>
                                        <div class="input-group input-group-sm">
                                            <span class="input-group-text">%</span>
                                            <input type="number" name="diskon_member" class="form-control" 
                                                   id="memberDiscount" min="0" max="100" value="0" 
                                                   oninput="updateSummary()">
                                        </div>
                                        <small class="text-muted">Diskon tambahan untuk member</small>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold">Pajak (PPN)</label>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control bg-light" 
                                                   id="taxPercentage" value="7" readonly>
                                            <span class="input-group-text">%</span>
                                        </div>
                                        <small class="text-muted">Pajak dihitung otomatis</small>
                                    </div>
                                </div>
                                
                                <!-- Informasi Diskon -->
                                <div class="mt-3" id="discountInfo" style="display: none;">
                                    <div class="alert alert-info alert-sm py-2 mb-0">
                                        <i class="fas fa-info-circle me-2"></i>
                                        <span id="discountMessage">Anda mendapat diskon Rp 1.000 per item</span>
                                    </div>
                                </div>
                                
                                <div class="mt-3">
                                    <label class="form-label small fw-bold">Uang Dibayar</label>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="uang_dibayar" class="form-control" 
                                               id="cashPaid" min="0" value="0" 
                                               oninput="updateChange()">
                                    </div>
                                    <div class="mt-2 text-end">
                                        <small class="text-muted">Kembalian: <span id="changeAmount" class="fw-bold">Rp 0</span></small>
                                    </div>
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
                            
                            <!-- Diskon per item -->
                            <div class="summary-item d-flex justify-content-between mb-2 small" id="itemDiscountSummary" style="display: none;">
                                <span class="text-muted">Diskon per Item</span>
                                <span id="itemDiscountAmount" class="text-success">-Rp 0</span>
                            </div>
                            
                            <!-- Diskon member -->
                            <div class="summary-item d-flex justify-content-between mb-2 small" id="memberDiscountSummary" style="display: none;">
                                <span class="text-muted">Diskon Member</span>
                                <span id="memberDiscountAmount">-Rp 0</span>
                            </div>
                            
                            <!-- Pajak otomatis -->
                            <div class="summary-item d-flex justify-content-between mb-3 small" id="taxSummary">
                                <span class="text-muted">Pajak (7%)</span>
                                <span id="taxAmount">Rp 0</span>
                            </div>
                            
                            <!-- Summary khusus kredit -->
                            <div class="credit-summary" id="creditSummary" style="display: none;">
                                <div class="summary-item d-flex justify-content-between mb-2 small">
                                    <span class="text-muted">Uang Muka</span>
                                    <span id="downPaymentAmount">Rp 0</span>
                                </div>
                                <div class="summary-item d-flex justify-content-between mb-3 small">
                                    <span class="text-muted">Sisa Piutang</span>
                                    <span id="remainingAmount" class="text-danger fw-bold">Rp 0</span>
                                </div>
                            </div>
                            
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h6 class="mb-0 fw-bold">
                                        <span id="totalLabel">Total Bayar</span>
                                    </h6>
                                    <h5 class="text-primary mb-0 fw-bold" id="grandTotalAmount">Rp 0</h5>
                                </div>
                                
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-primary btn-sm py-2" id="submitBtn">
                                        <i class="fas fa-check-circle me-2"></i>
                                        <span id="submitBtnText">Simpan Transaksi</span>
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
                    <input type="hidden" name="total_harga" id="totalHarga">
                    <input type="hidden" name="status_pembayaran" id="statusPembayaran" value="lunas">
                    <input type="hidden" name="diskon" id="hiddenDiscount" value="0">
                    <input type="hidden" name="pajak" id="hiddenTax" value="0">
                </form>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .product-list-container {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 5px;
    }
    
    .product-list-container::-webkit-scrollbar {
        width: 6px;
    }
    
    .product-list-container::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    .product-list-container::-webkit-scrollbar-thumb {
        background: #888;
        border-radius: 10px;
    }
    
    .product-list-container::-webkit-scrollbar-thumb:hover {
        background: #555;
    }
    
    .product-card {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .product-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-color: #0d6efd;
    }
    
    .product-card.selected {
        animation: pulse 0.3s ease-in-out;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.02); }
        100% { transform: scale(1); }
    }
    
    .product-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    /* Perbesar kotak jumlah */
    .qty-control {
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .qty-control .btn {
        width: 35px;
        height: 35px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        font-weight: bold;
    }
    
    .qty-control .form-control {
        width: 60px;
        text-align: center;
        padding: 0.5rem;
        font-size: 1rem;
        font-weight: bold;
        height: 35px;
        margin: 0 5px;
    }
    
    .empty-state {
        opacity: 0.5;
    }
    
    .credit-fields .alert-sm {
        font-size: 0.75rem;
        padding: 0.4rem 0.75rem;
    }
    
    .summary-item:last-child {
        border-bottom: 1px dashed #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 10px;
    }
    
    /* Tambahan untuk tampilan yang lebih baik */
    .cart-item td {
        vertical-align: middle !important;
    }
    
    .table-sm td {
        padding: 12px 8px !important;
    }
</style>
@endpush

@push('scripts')
<script>
    // Data dan state
    let cart = [];
    const TAX_PERCENTAGE = 7; // Pajak PPN 7%
    const DISCOUNT_PER_ITEM = 1000; // Diskon Rp 1.000 per item
    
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
        $(document).on('click', '.add-to-cart-btn', function(e) {
            e.stopPropagation();
            const card = $(this).closest('.product-card');
            addToCart(card);
        });
        
        // Klik kartu produk
        $(document).on('click', '.product-card', function(e) {
            if (!$(e.target).closest('.add-to-cart-btn').length && 
                !$(e.target).closest('.btn').length) {
                addToCart($(this));
            }
        });
        
        // Jenis pembayaran
        $('input[name="jenis_pembayaran"]').on('change', function() {
            togglePaymentFields($(this).val());
        });
        
        // Update jatuh tempo
        $('#dueDate').on('input', function() {
            const days = $(this).val();
            const today = new Date();
            const dueDate = new Date(today);
            dueDate.setDate(today.getDate() + parseInt(days));
            
            const options = { day: 'numeric', month: 'long', year: 'numeric' };
            $('#dueDateEstimation').text(dueDate.toLocaleDateString('id-ID', options));
        });
        
        // Update down payment
        $('#downPayment').on('input', updateCreditSummary);
        
        // Update uang dibayar otomatis
        $('#cashPaid').on('input', updateChange);
        
        // Update diskon member
        $('#memberDiscount').on('input', updateSummary);
        
        // Update jatuh tempo awal
        $('#dueDate').trigger('input');
        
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
            code: card.data('kode'),
            satuan: card.data('satuan')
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
            let totalQuantity = 0;
            
            cart.forEach((item, index) => {
                itemCount += item.quantity;
                totalQuantity += item.quantity;
                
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
                                    <small class="text-muted">Rp ${formatNumber(item.price)}/${item.satuan}</small>
                                </div>
                            </div>
                        </td>
                        <td class="align-middle text-center">
                            <span class="fw-bold">Rp ${formatNumber(item.price)}</span>
                        </td>
                        <td class="align-middle text-center">
                            <div class="input-group input-group-sm qty-control d-inline-flex">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="changeQuantity(${index}, -1)">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control text-center" 
                                       value="${item.quantity}" min="1" max="${item.stock}"
                                       onchange="updateQuantity(${index}, this.value)"
                                       onblur="validateQuantity(${index}, this.value)">
                                <button class="btn btn-outline-secondary" type="button" 
                                        onclick="changeQuantity(${index}, 1)">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <small class="d-block text-muted mt-1">${item.quantity} ${item.satuan}</small>
                        </td>
                        <td class="align-middle text-center fw-bold">
                            Rp ${formatNumber(subtotal)}
                        </td>
                        <td class="align-middle text-center">
                            <button class="btn btn-danger btn-sm px-2" 
                                    onclick="removeFromCart(${index})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `);
            });
            
            totalItems.text(itemCount);
            
            // Tampilkan info diskon jika ada item
            if (totalQuantity > 0) {
                $('#discountInfo').show();
                const totalDiscount = totalQuantity * DISCOUNT_PER_ITEM;
                $('#discountMessage').text(`Anda mendapat diskon Rp ${formatNumber(totalDiscount)} (Rp ${formatNumber(DISCOUNT_PER_ITEM)} per item)`);
            } else {
                $('#discountInfo').hide();
            }
        }
        
        updateSummary();
    }
    
    function updateSummary() {
        const paymentMethod = $('input[name="jenis_pembayaran"]:checked').val();
        
        if (paymentMethod === 'kredit') {
            updateCreditSummary();
        } else {
            updateCashSummary();
        }
        
        updateFormInputs();
    }
    
    function updateCashSummary() {
        const subtotal = getSubtotal();
        const memberDiscountPercent = parseFloat($('#memberDiscount').val()) || 0;
        
        // Hitung total jumlah semua item
        const totalQuantity = cart.reduce((total, item) => {
            return total + item.quantity;
        }, 0);
        
        // Hitung diskon per item
        let itemDiscount = 0;
        if (totalQuantity > 0) {
            itemDiscount = totalQuantity * DISCOUNT_PER_ITEM;
        }
        
        // Hitung diskon member (hanya untuk subtotal)
        const memberDiscount = (subtotal * memberDiscountPercent) / 100;
        
        // Total diskon
        const totalDiscount = itemDiscount + memberDiscount;
        
        // Hitung pajak otomatis 7% dari subtotal setelah diskon
        const taxableAmount = subtotal - totalDiscount;
        const tax = (taxableAmount * TAX_PERCENTAGE) / 100;
        
        // Total setelah semua diskon dan pajak
        const grandTotal = subtotal - totalDiscount + tax;
        
        // Update tampilan
        $('#subtotalAmount').text('Rp ' + formatNumber(subtotal));
        
        // Tampilkan diskon per item jika ada
        if (itemDiscount > 0) {
            $('#itemDiscountSummary').show();
            $('#itemDiscountAmount').text('-Rp ' + formatNumber(itemDiscount));
        } else {
            $('#itemDiscountSummary').hide();
        }
        
        // Tampilkan diskon member jika ada
        if (memberDiscount > 0) {
            $('#memberDiscountSummary').show();
            $('#memberDiscountAmount').text('-Rp ' + formatNumber(memberDiscount));
        } else {
            $('#memberDiscountSummary').hide();
        }
        
        $('#taxAmount').text('Rp ' + formatNumber(tax));
        $('#grandTotalAmount').text('Rp ' + formatNumber(grandTotal));
        
        // Hitung kembalian
        const cashPaid = parseFloat($('#cashPaid').val()) || 0;
        const change = cashPaid - grandTotal;
        $('#changeAmount').text('Rp ' + formatNumber(change > 0 ? change : 0));
        
        // Update hidden fields
        $('#hiddenDiscount').val(totalDiscount);
        $('#hiddenTax').val(tax);
        
        // Hide credit summary
        $('#creditSummary').hide();
        $('#totalLabel').text('Total Bayar');
        
        // Auto-set cash paid if tunai dan belum ada input
        if ($('#tunai').is(':checked') && cashPaid === 0 && grandTotal > 0) {
            $('#cashPaid').val(Math.ceil(grandTotal / 1000) * 1000); // Dibulatkan ke atas kelipatan 1000
            updateChange();
        }
    }
    
    function updateCreditSummary() {
        const subtotal = getSubtotal();
        const downPayment = parseFloat($('#downPayment').val()) || 0;
        const remaining = subtotal - downPayment;
        
        $('#subtotalAmount').text('Rp ' + formatNumber(subtotal));
        $('#downPaymentAmount').text('Rp ' + formatNumber(downPayment));
        $('#remainingAmount').text('Rp ' + formatNumber(remaining));
        $('#remainingBalance').text('Rp ' + formatNumber(remaining));
        
        // Update grand total
        $('#grandTotalAmount').text('Rp ' + formatNumber(subtotal));
        
        // Show/hide sections
        $('#itemDiscountSummary').hide();
        $('#memberDiscountSummary').hide();
        $('#taxSummary').hide();
        $('#creditSummary').show();
        $('#totalLabel').text('Total Transaksi');
        
        // Hide discount info
        $('#discountInfo').hide();
        
        // Update hidden fields
        $('#hiddenDiscount').val(0);
        $('#hiddenTax').val(0);
    }
    
    function getSubtotal() {
        return cart.reduce((total, item) => {
            return total + (item.price * item.quantity) - item.discount;
        }, 0);
    }
    
    function togglePaymentFields(method) {
        // Update status pembayaran hidden field
        $('#statusPembayaran').val(method === 'kredit' ? 'piutang' : 'lunas');
        
        if (method === 'kredit') {
            $('#creditFields').show();
            $('#cashFields').hide();
            $('#submitBtnText').text('Simpan Transaksi Kredit');
            
            // Update summary untuk kredit
            updateCreditSummary();
        } else {
            $('#creditFields').hide();
            $('#cashFields').show();
            $('#submitBtnText').text('Simpan Transaksi');
            
            // Update summary untuk tunai
            updateSummary();
        }
    }
    
    function changeQuantity(index, delta) {
        const item = cart[index];
        const newQty = item.quantity + delta;
        
        if (newQty >= 1 && newQty <= item.stock) {
            item.quantity = newQty;
            updateCart();
        } else if (newQty < 1) {
            removeFromCart(index);
        } else {
            showToast('error', 'Stok tidak mencukupi!');
        }
    }
    
    function updateQuantity(index, value) {
        const item = cart[index];
        const newQty = parseInt(value);
        
        if (isNaN(newQty) || newQty < 1) {
            removeFromCart(index);
            return;
        }
        
        if (newQty >= 1 && newQty <= item.stock) {
            item.quantity = newQty;
            updateCart();
        } else {
            showToast('error', 'Stok tidak mencukupi!');
            // Reset ke nilai sebelumnya
            updateCart();
        }
    }
    
    function validateQuantity(index, value) {
        const item = cart[index];
        const newQty = parseInt(value);
        
        if (isNaN(newQty) || newQty < 1) {
            item.quantity = 1;
            updateCart();
        } else if (newQty > item.stock) {
            showToast('error', 'Stok tidak mencukupi!');
            item.quantity = item.stock;
            updateCart();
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
    
    function updateChange() {
        // Hanya untuk pembayaran tunai
        if ($('#tunai').is(':checked')) {
            const paid = parseFloat($('#cashPaid').val()) || 0;
            const subtotal = getSubtotal();
            const memberDiscountPercent = parseFloat($('#memberDiscount').val()) || 0;
            
            // Hitung total jumlah item
            const totalQuantity = cart.reduce((total, item) => {
                return total + item.quantity;
            }, 0);
            
            // Hitung diskon per item
            let itemDiscount = 0;
            if (totalQuantity > 0) {
                itemDiscount = totalQuantity * DISCOUNT_PER_ITEM;
            }
            
            const memberDiscount = (subtotal * memberDiscountPercent) / 100;
            const totalDiscount = itemDiscount + memberDiscount;
            const taxableAmount = subtotal - totalDiscount;
            const tax = (taxableAmount * TAX_PERCENTAGE) / 100;
            const grandTotal = subtotal - totalDiscount + tax;
            const change = paid - grandTotal;
            
            $('#changeAmount').text('Rp ' + formatNumber(change > 0 ? change : 0));
        }
    }
    
    function updateFormInputs() {
        const productIds = cart.map(item => item.id);
        const prices = cart.map(item => item.price);
        const quantities = cart.map(item => item.quantity);
        const discounts = cart.map(item => item.discount);
        
        $('#productIds').val(productIds.join(','));
        $('#productPrices').val(prices.join(','));
        $('#productQuantities').val(quantities.join(','));
        $('#productDiscounts').val(discounts.join(','));
        $('#totalHarga').val(getSubtotal());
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
        e.preventDefault();
        
        // Validasi dasar
        if (cart.length === 0) {
            showToast('error', 'Keranjang belanja kosong!');
            return false;
        }
        
        const method = $('input[name="jenis_pembayaran"]:checked').val();
        
        // Validasi khusus kredit
        if (method === 'kredit') {
            const downPayment = parseFloat($('#downPayment').val()) || 0;
            const subtotal = getSubtotal();
            
            if (downPayment < 0 || downPayment > subtotal) {
                showToast('error', 'Uang muka tidak valid!');
                return false;
            }
            
            const dueDate = $('#dueDate').val();
            if (!dueDate || dueDate < 1 || dueDate > 365) {
                showToast('error', 'Jatuh tempo harus antara 1-365 hari!');
                return false;
            }
            
            // Konfirmasi transaksi kredit
            Swal.fire({
                title: 'Konfirmasi Transaksi Kredit',
                html: `Transaksi ini akan dicatat sebagai piutang.<br>
                       <strong>Total Transaksi:</strong> Rp ${formatNumber(subtotal)}<br>
                       <strong>Uang Muka:</strong> Rp ${formatNumber(downPayment)}<br>
                       <strong>Sisa Piutang:</strong> Rp ${formatNumber(subtotal - downPayment)}<br>
                       <strong>Jatuh Tempo:</strong> ${$('#dueDateEstimation').text()}`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Update form data terakhir
                    updateFormInputs();
                    
                    // Tampilkan loading
                    $('#submitBtn').html('<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...');
                    $('#submitBtn').prop('disabled', true);
                    
                    // Submit form
                    $(this).off('submit').submit();
                }
            });
            
            return false;
        }
        
        // Validasi untuk tunai
        if (method === 'tunai') {
            const subtotal = getSubtotal();
            const memberDiscountPercent = parseFloat($('#memberDiscount').val()) || 0;
            
            // Hitung total jumlah item
            const totalQuantity = cart.reduce((total, item) => {
                return total + item.quantity;
            }, 0);
            
            // Hitung diskon per item
            let itemDiscount = 0;
            if (totalQuantity > 0) {
                itemDiscount = totalQuantity * DISCOUNT_PER_ITEM;
            }
            
            const memberDiscount = (subtotal * memberDiscountPercent) / 100;
            const totalDiscount = itemDiscount + memberDiscount;
            const taxableAmount = subtotal - totalDiscount;
            const tax = (taxableAmount * TAX_PERCENTAGE) / 100;
            const grandTotal = subtotal - totalDiscount + tax;
            const paid = parseFloat($('#cashPaid').val()) || 0;
            
            if (paid < grandTotal) {
                showToast('error', 'Uang dibayar kurang dari total!');
                return false;
            }
            
            // Siapkan detail transaksi
            let transactionDetails = `
                <strong>Subtotal:</strong> Rp ${formatNumber(subtotal)}<br>`;
            
            if (itemDiscount > 0) {
                transactionDetails += `<strong>Diskon per Item (Rp ${formatNumber(DISCOUNT_PER_ITEM)} × ${totalQuantity}):</strong> -Rp ${formatNumber(itemDiscount)}<br>`;
            }
            
            if (memberDiscount > 0) {
                transactionDetails += `<strong>Diskon Member:</strong> -Rp ${formatNumber(memberDiscount)}<br>`;
            }
            
            transactionDetails += `
                <strong>Pajak (${TAX_PERCENTAGE}%):</strong> Rp ${formatNumber(tax)}<br>
                <strong>Total Bayar:</strong> Rp ${formatNumber(grandTotal)}<br>
                <strong>Uang Dibayar:</strong> Rp ${formatNumber(paid)}<br>
                <strong>Kembalian:</strong> Rp ${formatNumber(paid - grandTotal)}`;
            
            // Konfirmasi transaksi tunai
            Swal.fire({
                title: 'Konfirmasi Transaksi Tunai',
                html: transactionDetails,
                icon: 'info',
                showCancelButton: true,
                confirmButtonText: 'Ya, Simpan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Update form data terakhir
                    updateFormInputs();
                    
                    // Tampilkan loading
                    $('#submitBtn').html('<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...');
                    $('#submitBtn').prop('disabled', true);
                    
                    // Submit form
                    $(this).off('submit').submit();
                }
            });
            
            return false;
        }
    });
</script>
@endpush
@endsection