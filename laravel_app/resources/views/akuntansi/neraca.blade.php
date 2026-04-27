<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Neraca - SIA Penjualan Buah</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f7fa;
            color: #333;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 25px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .company-info {
            margin-bottom: 20px;
        }
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .company-address {
            font-size: 14px;
            opacity: 0.9;
        }
        .report-title {
            font-size: 28px;
            margin: 15px 0;
        }
        .report-subtitle {
            font-size: 16px;
            opacity: 0.9;
        }
        .filters {
            background: #f8f9fa;
            padding: 20px 30px;
            display: flex;
            gap: 15px;
            justify-content: center;
            border-bottom: 1px solid #e9ecef;
        }
        .filter-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        select, button {
            padding: 10px 15px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            background-color: #2196F3;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 600;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #1976D2;
        }
        .balance-sheet {
            display: flex;
            min-height: 500px;
        }
        .column {
            flex: 1;
            padding: 30px;
        }
        .assets-column {
            background: linear-gradient(to bottom, #f8f9fa, white);
            border-right: 1px solid #e9ecef;
        }
        .liabilities-column {
            background: linear-gradient(to bottom, #f8f9fa, white);
        }
        .section-title {
            color: #2c3e50;
            border-bottom: 2px solid;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 20px;
            display: flex;
            justify-content: space-between;
        }
        .assets-title {
            border-color: #4CAF50;
        }
        .liabilities-title {
            border-color: #2196F3;
        }
        .account-group {
            margin-bottom: 25px;
        }
        .group-title {
            font-weight: 600;
            color: #495057;
            margin-bottom: 10px;
            padding-left: 10px;
            border-left: 4px solid;
        }
        .assets-group .group-title {
            border-color: #4CAF50;
        }
        .liabilities-group .group-title {
            border-color: #2196F3;
        }
        .account-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .account-item:hover {
            background-color: #f8f9fa;
        }
        .account-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .account-code {
            font-family: 'Courier New', monospace;
            background: #f1f8e9;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.85em;
            color: #5a6268;
        }
        .account-amount {
            font-weight: 600;
            text-align: right;
        }
        .subtotal {
            font-weight: bold;
            padding: 15px 0;
            border-top: 2px solid #dee2e6;
            border-bottom: 2px solid #dee2e6;
            margin: 15px 0;
            display: flex;
            justify-content: space-between;
        }
        .total {
            font-size: 20px;
            font-weight: bold;
            background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .balanced {
            color: #2e7d32;
        }
        .not-balanced {
            color: #c62828;
        }
        .actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 20px;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }
        .action-btn {
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }
        .print-btn {
            background-color: #2196F3;
            color: white;
        }
        .export-btn {
            background-color: #4CAF50;
            color: white;
        }
        .compare-btn {
            background-color: #FF9800;
            color: white;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .notes {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin: 20px 30px;
        }
        .notes-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 10px;
        }
        .balance-check {
            text-align: center;
            padding: 20px;
            font-size: 18px;
            font-weight: bold;
        }
        .equal {
            color: #2e7d32;
        }
        .not-equal {
            color: #c62828;
        }
        .date-info {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 14px;
        }
        .comparison {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-info">
                <div class="company-name">TOKO BUAH SEGAR MURNI</div>
                <div class="company-address">Jl. Raya Buah No. 123, Jakarta - Telp: (021) 1234567</div>
            </div>
            <div class="report-title">NERACA</div>
            <div class="report-subtitle" id="balance-date">Per 31 Januari 2024</div>
            <div class="date-info">
                <div>Mata Uang: Rupiah (IDR)</div>
                <div>Basis Akuntansi: Akrual</div>
            </div>
        </div>

        <div class="filters">
            <div class="filter-group">
                <label>Tanggal Neraca:</label>
                <input type="date" id="balance-date-input" value="2024-01-31">
            </div>
            <div class="filter-group">
                <label>Jenis Laporan:</label>
                <select id="report-type">
                    <option value="comparative">Komparatif</option>
                    <option value="single">Tunggal</option>
                    <option value="consolidated">Konsolidasi</option>
                </select>
            </div>
            <button onclick="loadBalanceSheet()">🔍 Tampilkan Neraca</button>
        </div>

        <div class="balance-sheet">
            <div class="column assets-column">
                <div class="section-title assets-title">
                    <span>AKTIVA (ASET)</span>
                    <span id="total-assets">Rp 0</span>
                </div>
                
                <div class="account-group assets-group">
                    <div class="group-title">Aktiva Lancar</div>
                    <div id="current-assets">
                        <!-- Current assets will be loaded here -->
                    </div>
                </div>
                
                <div class="account-group assets-group">
                    <div class="group-title">Aktiva Tetap</div>
                    <div id="fixed-assets">
                        <!-- Fixed assets will be loaded here -->
                    </div>
                </div>
                
                <div class="account-group assets-group">
                    <div class="group-title">Aktiva Lainnya</div>
                    <div id="other-assets">
                        <!-- Other assets will be loaded here -->
                    </div>
                </div>
                
                <div class="total">
                    <div>TOTAL AKTIVA</div>
                    <div id="grand-total-assets" class="balanced">Rp 0</div>
                </div>
            </div>
            
            <div class="column liabilities-column">
                <div class="section-title liabilities-title">
                    <span>PASIVA (KEWAJIBAN & MODAL)</span>
                    <span id="total-liabilities-equity">Rp 0</span>
                </div>
                
                <div class="account-group liabilities-group">
                    <div class="group-title">Kewajiban Lancar</div>
                    <div id="current-liabilities">
                        <!-- Current liabilities will be loaded here -->
                    </div>
                </div>
                
                <div class="account-group liabilities-group">
                    <div class="group-title">Kewajiban Jangka Panjang</div>
                    <div id="long-term-liabilities">
                        <!-- Long term liabilities will be loaded here -->
                    </div>
                </div>
                
                <div class="account-group liabilities-group">
                    <div class="group-title">Modal</div>
                    <div id="equity">
                        <!-- Equity will be loaded here -->
                    </div>
                </div>
                
                <div class="total">
                    <div>TOTAL PASIVA</div>
                    <div id="grand-total-liabilities-equity" class="balanced">Rp 0</div>
                </div>
            </div>
        </div>

        <div class="balance-check">
            <div id="balance-status" class="equal">✓ Neraca Seimbang</div>
            <div style="font-size: 14px; margin-top: 5px; color: #6c757d;">
                Aktiva = Pasiva
            </div>
        </div>

        <div class="notes">
            <div class="notes-title">Catatan Penting:</div>
            <div>1. Nilai persediaan dinilai dengan metode FIFO</div>
            <div>2. Aktiva tetap disusutkan dengan metode garis lurus</div>
            <div>3. Laporan disusun berdasarkan Standar Akuntansi Keuangan (SAK)</div>
        </div>

        <div class="actions">
            <button class="action-btn print-btn" onclick="printReport()">
                🖨️ Cetak Neraca
            </button>
            <button class="action-btn export-btn" onclick="exportToExcel()">
                📥 Export Excel
            </button>
            <button class="action-btn compare-btn" onclick="showComparison()">
                📊 Bandingkan Periode
            </button>
        </div>
    </div>

    <script>
        // Sample balance sheet data
        const balanceSheetData = {
            currentDate: '31 Januari 2024',
            assets: {
                current: [
                    { code: '1101', name: 'Kas dan Setara Kas', amount: 75000000 },
                    { code: '1102', name: 'Bank BCA', amount: 125000000 },
                    { code: '1201', name: 'Piutang Usaha', amount: 35000000 },
                    { code: '1202', name: 'Persediaan Buah', amount: 85000000 },
                    { code: '1203', name: 'Persediaan Perlengkapan', amount: 15000000 }
                ],
                fixed: [
                    { code: '1301', name: 'Tanah', amount: 200000000 },
                    { code: '1302', name: 'Bangunan', amount: 350000000 },
                    { code: '1303', name: 'Kendaraan Operasional', amount: 85000000 },
                    { code: '1304', name: 'Peralatan Toko', amount: 45000000 },
                    { code: '1305', name: 'Akumulasi Penyusutan', amount: -25000000 }
                ],
                other: [
                    { code: '1401', name: 'Uang Muka', amount: 10000000 },
                    { code: '1402', name: 'Biaya Dibayar Dimuka', amount: 5000000 }
                ]
            },
            liabilities: {
                current: [
                    { code: '2101', name: 'Hutang Usaha', amount: 45000000 },
                    { code: '2102', name: 'Hutang Gaji', amount: 15000000 },
                    { code: '2103', name: 'Hutang Pajak', amount: 7500000 }
                ],
                longTerm: [
                    { code: '2201', name: 'Hutang Bank (5 Tahun)', amount: 150000000 }
                ]
            },
            equity: [
                { code: '3101', name: 'Modal Saham', amount: 500000000 },
                { code: '3102', name: 'Laba Ditahan', amount: 125000000 },
                { code: '3103', name: 'Laba Tahun Berjalan', amount: 67500000 }
            ]
        };

        function loadBalanceSheet() {
            updateDate();
            loadAssets();
            loadLiabilities();
            loadEquity();
            calculateTotals();
            checkBalance();
        }

        function updateDate() {
            const dateInput = document.getElementById('balance-date-input').value;
            const date = new Date(dateInput);
            const formattedDate = date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            });
            document.getElementById('balance-date').textContent = `Per ${formattedDate}`;
        }

        function loadAssets() {
            // Current Assets
            const currentAssetsDiv = document.getElementById('current-assets');
            currentAssetsDiv.innerHTML = '';
            balanceSheetData.assets.current.forEach(item => {
                currentAssetsDiv.innerHTML += createAccountItem(item);
            });

            // Fixed Assets
            const fixedAssetsDiv = document.getElementById('fixed-assets');
            fixedAssetsDiv.innerHTML = '';
            balanceSheetData.assets.fixed.forEach(item => {
                fixedAssetsDiv.innerHTML += createAccountItem(item);
            });

            // Other Assets
            const otherAssetsDiv = document.getElementById('other-assets');
            otherAssetsDiv.innerHTML = '';
            balanceSheetData.assets.other.forEach(item => {
                otherAssetsDiv.innerHTML += createAccountItem(item);
            });
        }

        function loadLiabilities() {
            // Current Liabilities
            const currentLiabilitiesDiv = document.getElementById('current-liabilities');
            currentLiabilitiesDiv.innerHTML = '';
            balanceSheetData.liabilities.current.forEach(item => {
                currentLiabilitiesDiv.innerHTML += createAccountItem(item);
            });

            // Long Term Liabilities
            const longTermLiabilitiesDiv = document.getElementById('long-term-liabilities');
            longTermLiabilitiesDiv.innerHTML = '';
            balanceSheetData.liabilities.longTerm.forEach(item => {
                longTermLiabilitiesDiv.innerHTML += createAccountItem(item);
            });
        }

        function loadEquity() {
            const equityDiv = document.getElementById('equity');
            equityDiv.innerHTML = '';
            balanceSheetData.equity.forEach(item => {
                equityDiv.innerHTML += createAccountItem(item);
            });
        }

        function createAccountItem(item) {
            return `
                <div class="account-item">
                    <div class="account-info">
                        <span class="account-code">${item.code}</span>
                        <span>${item.name}</span>
                    </div>
                    <div class="account-amount">
                        Rp ${Math.abs(item.amount).toLocaleString('id-ID')}
                    </div>
                </div>
            `;
        }

        function calculateTotals() {
            // Calculate assets total
            const currentAssetsTotal = balanceSheetData.assets.current.reduce((sum, item) => sum + item.amount, 0);
            const fixedAssetsTotal = balanceSheetData.assets.fixed.reduce((sum, item) => sum + item.amount, 0);
            const otherAssetsTotal = balanceSheetData.assets.other.reduce((sum, item) => sum + item.amount, 0);
            const totalAssets = currentAssetsTotal + fixedAssetsTotal + otherAssetsTotal;

            // Calculate liabilities total
            const currentLiabilitiesTotal = balanceSheetData.liabilities.current.reduce((sum, item) => sum + item.amount, 0);
            const longTermLiabilitiesTotal = balanceSheetData.liabilities.longTerm.reduce((sum, item) => sum + item.amount, 0);
            const totalLiabilities = currentLiabilitiesTotal + longTermLiabilitiesTotal;

            // Calculate equity total
            const equityTotal = balanceSheetData.equity.reduce((sum, item) => sum + item.amount, 0);

            const totalLiabilitiesEquity = totalLiabilities + equityTotal;

            // Update totals display
            document.getElementById('total-assets').textContent = `Rp ${totalAssets.toLocaleString('id-ID')}`;
            document.getElementById('total-liabilities-equity').textContent = `Rp ${totalLiabilitiesEquity.toLocaleString('id-ID')}`;
            
            document.getElementById('grand-total-assets').textContent = `Rp ${totalAssets.toLocaleString('id-ID')}`;
            document.getElementById('grand-total-liabilities-equity').textContent = `Rp ${totalLiabilitiesEquity.toLocaleString('id-ID')}`;

            // Add subtotals
            addSubtotal('current-assets', 'Total Aktiva Lancar', currentAssetsTotal);
            addSubtotal('fixed-assets', 'Total Aktiva Tetap', fixedAssetsTotal);
            addSubtotal('other-assets', 'Total Aktiva Lainnya', otherAssetsTotal);
            
            addSubtotal('current-liabilities', 'Total Kewajiban Lancar', currentLiabilitiesTotal);
            addSubtotal('long-term-liabilities', 'Total Kewajiban Jangka Panjang', longTermLiabilitiesTotal);
            addSubtotal('equity', 'Total Modal', equityTotal);
        }

        function addSubtotal(containerId, label, amount) {
            const container = document.getElementById(containerId);
            if (container) {
                container.innerHTML += `
                    <div class="subtotal">
                        <div>${label}</div>
                        <div class="account-amount">Rp ${amount.toLocaleString('id-ID')}</div>
                    </div>
                `;
            }
        }

        function checkBalance() {
            const totalAssets = parseTotal(document.getElementById('grand-total-assets').textContent);
            const totalLiabilitiesEquity = parseTotal(document.getElementById('grand-total-liabilities-equity').textContent);
            
            const statusElement = document.getElementById('balance-status');
            
            if (Math.abs(totalAssets - totalLiabilitiesEquity) < 1000) { // Allow small rounding differences
                statusElement.textContent = '✓ Neraca Seimbang';
                statusElement.className = 'equal';
            } else {
                statusElement.textContent = '✗ Neraca Tidak Seimbang';
                statusElement.className = 'not-equal';
            }
        }

        function parseTotal(text) {
            return parseInt(text.replace(/[^0-9]/g, ''));
        }

        function printReport() {
            window.print();
        }

        function exportToExcel() {
            alert('Neraca berhasil diexport ke Excel!');
        }

        function showComparison() {
            alert('Fitur perbandingan periode akan ditampilkan di sini');
        }

        // Initial load
        loadBalanceSheet();
    </script>
</body>
</html>