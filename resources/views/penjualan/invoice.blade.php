<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $penjualan->kode_transaksi }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            color: #333;
        }
        
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .invoice-header {
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        
        .invoice-title {
            font-size: 24px;
            font-weight: bold;
            margin: 0;
        }
        
        .invoice-subtitle {
            font-size: 14px;
            color: #666;
            margin: 5px 0 0 0;
        }
        
        .company-info {
            text-align: right;
        }
        
        .company-name {
            font-size: 18px;
            font-weight: bold;
            margin: 0;
        }
        
        .company-details {
            margin: 5px 0 0 0;
            color: #666;
        }
        
        .invoice-details {
            margin-bottom: 20px;
        }
        
        .detail-row {
            display: flex;
            margin-bottom: 5px;
        }
        
        .detail-label {
            width: 150px;
            font-weight: bold;
        }
        
        .detail-value {
            flex: 1;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .table th {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px;
            text-align: left;
            font-weight: bold;
        }
        
        .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
        }
        
        .table tfoot td {
            font-weight: bold;
            background-color: #f8f9fa;
        }
        
        .text-right {
            text-align: right;
        }
        
        .text-center {
            text-align: center;
        }
        
        .summary-table {
            width: 300px;
            margin-left: auto;
            margin-top: 20px;
        }
        
        .footer {
            margin-top: 40px;
            border-top: 1px dashed #999;
            padding-top: 20px;
            font-size: 10px;
            color: #666;
            text-align: center;
        }
        
        .status-badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        
        .status-selesai {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-piutang {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-batal {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        @media print {
            body {
                font-size: 11px;
            }
            
            .no-print {
                display: none;
            }
            
            .invoice-container {
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h1 class="invoice-title">INVOICE</h1>
                    <p class="invoice-subtitle">#{{ $penjualan->kode_transaksi }}</p>
                </div>
                <div class="company-info">
                    <h2 class="company-name">Toko Buah Segar</h2>
                    <p class="company-details">
                        Jl. Buah Segar No. 123<br>
                        Jakarta 12345<br>
                        Telp: (021) 12345678
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Informasi Transaksi -->
        <div class="invoice-details">
            <div class="detail-row">
                <div class="detail-label">Tanggal:</div>
                <div class="detail-value">{{ $penjualan->tanggal->format('d F Y') }}</div>
                <div class="detail-label">Pelanggan:</div>
                <div class="detail-value">{{ $penjualan->pelanggan->nama ?? 'Umum' }}</div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Kasir:</div>
                <div class="detail-value">{{ $penjualan->user->name }}</div>
                <div class="detail-label">Status:</div>
                <div class="detail-value">
                    @php
                        $statusClass = [
                            'selesai' => 'status-selesai',
                            'piutang' => 'status-piutang',
                            'batal' => 'status-batal'
                        ][$penjualan->status] ?? '';
                    @endphp
                    <span class="status-badge {{ $statusClass }}">
                        {{ strtoupper($penjualan->status) }}
                    </span>
                </div>
            </div>
            <div class="detail-row">
                <div class="detail-label">Pembayaran:</div>
                <div class="detail-value">{{ strtoupper($penjualan->jenis_pembayaran) }}</div>
                @if($penjualan->jenis_pembayaran == 'kredit' && $penjualan->jatuh_tempo)
                <div class="detail-label">Jatuh Tempo:</div>
                <div class="detail-value">
                    {{ $penjualan->tanggal->addDays($penjualan->jatuh_tempo)->format('d F Y') }}
                </div>
                @endif
            </div>
        </div>
        
        <!-- Detail Produk -->
        <table class="table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th>Produk</th>
                    <th width="12%" class="text-center">Harga</th>
                    <th width="10%" class="text-center">Qty</th>
                    <th width="12%" class="text-center">Diskon</th>
                    <th width="15%" class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan->details as $index => $detail)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>
                        {{ $detail->produk->nama_produk }}
                        <br>
                        <small>{{ $detail->produk->kode_produk }} | {{ $detail->produk->satuan }}</small>
                    </td>
                    <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $detail->jumlah }}</td>
                    <td class="text-right">Rp {{ number_format($detail->diskon_item, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <!-- Ringkasan -->
        <table class="summary-table">
            <tr>
                <td>Subtotal:</td>
                <td class="text-right">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Diskon:</td>
                <td class="text-right">Rp {{ number_format($penjualan->diskon, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Pajak:</td>
                <td class="text-right">Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</td>
            </tr>
            <tr style="border-top: 2px solid #333;">
                <td><strong>GRAND TOTAL:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</strong></td>
            </tr>
            @if($penjualan->jenis_pembayaran == 'kredit')
            <tr>
                <td>Uang Dibayar:</td>
                <td class="text-right">Rp {{ number_format($penjualan->uang_dibayar, 0, ',', '.') }}</td>
            </tr>
            <tr style="border-top: 1px solid #dee2e6;">
                <td><strong>SISA PIUTANG:</strong></td>
                <td class="text-right"><strong>Rp {{ number_format($penjualan->grand_total - $penjualan->uang_dibayar, 0, ',', '.') }}</strong></td>
            </tr>
            @else
            <tr>
                <td>Uang Dibayar:</td>
                <td class="text-right">Rp {{ number_format($penjualan->uang_dibayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembalian:</td>
                <td class="text-right">Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
        
        <!-- Catatan -->
        @if($penjualan->catatan)
        <div style="margin-top: 30px;">
            <h4>Catatan:</h4>
            <p>{{ $penjualan->catatan }}</p>
        </div>
        @endif
        
        <!-- Footer -->
        <div class="footer">
            <p>Invoice ini dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
            <p>Terima kasih telah berbelanja di Toko Buah Segar</p>
        </div>
        
        <!-- Tombol Print -->
        <div class="no-print" style="text-align: center; margin-top: 30px;">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print me-1"></i>Cetak Invoice
            </button>
            <button onclick="window.close()" class="btn btn-secondary ms-2">
                <i class="fas fa-times me-1"></i>Tutup
            </button>
        </div>
    </div>
    
    <script>
        // Auto print saat halaman dimuat (opsional)
        window.onload = function() {
            // Jika ingin auto print, aktifkan baris di bawah:
            // window.print();
        };
    </script>
</body>
</html>