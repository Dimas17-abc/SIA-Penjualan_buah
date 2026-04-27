<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $penjualan->kode_transaksi }}</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            margin: 0;
            padding: 20px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #ddd;
            padding: 20px;
        }
        .invoice-header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .invoice-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .invoice-header p {
            margin: 5px 0;
        }
        .invoice-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 30px;
        }
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .invoice-table th, .invoice-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .invoice-table th {
            background-color: #f5f5f5;
        }
        .invoice-total {
            text-align: right;
            margin-bottom: 30px;
        }
        .invoice-total table {
            width: 300px;
            margin-left: auto;
        }
        .invoice-footer {
            text-align: center;
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px dashed #ddd;
        }
        .text-right {
            text-align: right;
        }
        @media print {
            body {
                padding: 0;
            }
            .no-print {
                display: none;
            }
            .invoice-container {
                border: none;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <button onclick="window.print()" class="btn-print" style="padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer;">
            🖨️ Print Invoice
        </button>
        <button onclick="window.close()" class="btn-close" style="padding: 10px 20px; background: #dc3545; color: white; border: none; cursor: pointer;">
            ✕ Tutup
        </button>
    </div>

    <div class="invoice-container">
        <!-- Header -->
        <div class="invoice-header">
            <h1>TOKO BUAH SEGAR</h1>
            <p>Jl. Raya Buah No. 123, Jakarta</p>
            <p>Telp: (021) 123456 | Email: info@tokobuahsegar.com</p>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info">
            <div>
                <h3>INVOICE</h3>
                <p><strong>No. Invoice:</strong> {{ $penjualan->kode_transaksi }}</p>
                <p><strong>Tanggal:</strong> {{ $penjualan->tanggal->format('d/m/Y') }}</p>
            </div>
            <div>
                <h3>KEPADA</h3>
                <p><strong>{{ $penjualan->pelanggan->nama_pelanggan ?? 'Pelanggan Umum' }}</strong></p>
                @if($penjualan->pelanggan)
                <p>{{ $penjualan->pelanggan->alamat }}</p>
                <p>Telp: {{ $penjualan->pelanggan->telepon }}</p>
                @endif
            </div>
        </div>

        <!-- Items Table -->
        <table class="invoice-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th class="text-right">Harga</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Diskon</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penjualan->details as $detail)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $detail->produk->nama_produk }}</td>
                    <td class="text-right">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                    <td class="text-right">{{ $detail->jumlah }} {{ $detail->produk->satuan }}</td>
                    <td class="text-right">Rp {{ number_format($detail->diskon_item, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Total -->
        <div class="invoice-total">
            <table>
                <tr>
                    <td>Subtotal:</td>
                    <td class="text-right">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Diskon:</td>
                    <td class="text-right">(Rp {{ number_format($penjualan->diskon, 0, ',', '.') }})</td>
                </tr>
                <tr>
                    <td>Pajak:</td>
                    <td class="text-right">Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</td>
                </tr>
                <tr style="border-top: 2px solid #000;">
                    <td><strong>GRAND TOTAL:</strong></td>
                    <td class="text-right"><strong>Rp {{ number_format($penjualan->grand_total, 0, ',', '.') }}</strong></td>
                </tr>
                @if($penjualan->jenis_pembayaran == 'tunai')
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
        </div>

        <!-- Footer -->
        <div class="invoice-footer">
            <div style="margin-bottom: 30px;">
                <p><strong>Status Pembayaran:</strong> 
                    <span style="padding: 5px 10px; background: {{ $penjualan->status == 'selesai' ? '#28a745' : '#ffc107' }}; color: white;">
                        {{ strtoupper($penjualan->status) }}
                    </span>
                </p>
                <p><strong>Metode Pembayaran:</strong> {{ strtoupper($penjualan->jenis_pembayaran) }}</p>
                @if($penjualan->jenis_pembayaran == 'kredit' && $penjualan->jatuh_tempo)
                <p><strong>Jatuh Tempo:</strong> {{ \Carbon\Carbon::parse($penjualan->tanggal)->addDays($penjualan->jatuh_tempo)->format('d/m/Y') }}</p>
                @endif
            </div>
            
            <div style="display: flex; justify-content: space-between;">
                <div style="text-align: center;">
                    <p>Pelanggan,</p>
                    <br><br><br>
                    <p>________________________</p>
                </div>
                <div style="text-align: center;">
                    <p>Hormat Kami,</p>
                    <br><br><br>
                    <p>________________________</p>
                    <p>{{ $penjualan->user->name }}</p>
                </div>
            </div>
            
            <div style="margin-top: 30px; font-size: 12px; color: #666;">
                <p>Terima kasih telah berbelanja di Toko Buah Segar</p>
                <p>* Simpan invoice ini sebagai bukti transaksi *</p>
            </div>
        </div>
    </div>

    <script>
        // Auto print jika diinginkan
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>