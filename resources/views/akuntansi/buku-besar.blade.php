<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Besar - SIA Penjualan Buah</title>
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
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            padding: 30px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #4CAF50;
        }
        .header h1 {
            color: #2c3e50;
            margin: 0;
        }
        .period-selector {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        .period-selector select, .period-selector input {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        .search-box {
            margin-bottom: 20px;
        }
        .search-box input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .debit {
            color: #2e7d32;
            font-weight: bold;
        }
        .kredit {
            color: #c62828;
            font-weight: bold;
        }
        .account-code {
            font-family: monospace;
            background: #f1f8e9;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 0.9em;
        }
        .balance-section {
            background: #e8f5e9;
            padding: 15px;
            border-radius: 8px;
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            font-weight: bold;
        }
        .actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-print {
            background-color: #2196F3;
            color: white;
        }
        .btn-export {
            background-color: #FF9800;
            color: white;
        }
        .btn-filter {
            background-color: #9C27B0;
            color: white;
        }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .account-group {
            background: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .account-group h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📒 Buku Besar</h1>
            <div>
                <span>Tanggal: <strong id="current-date"></strong></span>
            </div>
        </div>

        <div class="period-selector">
            <select id="period-select">
                <option value="monthly">Bulan Ini</option>
                <option value="quarterly">Triwulan</option>
                <option value="yearly">Tahun Ini</option>
                <option value="custom">Custom</option>
            </select>
            <input type="month" id="month-select" value="<?= date('Y-m') ?>">
            <input type="text" id="search-account" placeholder="Cari akun...">
            <button class="btn btn-filter" onclick="applyFilter()">Terapkan Filter</button>
        </div>

        <div class="search-box">
            <input type="text" placeholder="🔍 Cari transaksi atau keterangan...">
        </div>

        <div class="account-group">
            <h3>💳 Aktiva (Aset)</h3>
            <div id="asset-accounts">
                <!-- Asset accounts will be loaded here -->
            </div>
        </div>

        <div class="account-group">
            <h3>📊 Kewajiban (Liabilitas)</h3>
            <div id="liability-accounts">
                <!-- Liability accounts will be loaded here -->
            </div>
        </div>

        <div class="account-group">
            <h3>👑 Ekuitas (Modal)</h3>
            <div id="equity-accounts">
                <!-- Equity accounts will be loaded here -->
            </div>
        </div>

        <div class="account-group">
            <h3>💰 Pendapatan</h3>
            <div id="revenue-accounts">
                <!-- Revenue accounts will be loaded here -->
            </div>
        </div>

        <div class="account-group">
            <h3>💸 Beban (Pengeluaran)</h3>
            <div id="expense-accounts">
                <!-- Expense accounts will be loaded here -->
            </div>
        </div>

        <div class="balance-section">
            <div>
                Total Saldo Debit: <span class="debit" id="total-debit">Rp 0</span>
            </div>
            <div>
                Total Saldo Kredit: <span class="kredit" id="total-kredit">Rp 0</span>
            </div>
            <div>
                Selisih: <span id="balance-diff">Rp 0</span>
            </div>
        </div>

        <div class="actions">
            <button class="btn btn-print" onclick="printReport()">🖨️ Cetak Laporan</button>
            <button class="btn btn-export" onclick="exportToExcel()">📥 Export Excel</button>
            <button class="btn btn-filter" onclick="showDetailModal()">📋 Detail Transaksi</button>
        </div>
    </div>

    <script>
        document.getElementById('current-date').textContent = new Date().toLocaleDateString('id-ID', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });

        // Sample data for demonstration
        const accounts = [
            { code: '1101', name: 'Kas', type: 'asset', debit: 50000000, credit: 0 },
            { code: '1102', name: 'Bank BCA', type: 'asset', debit: 150000000, credit: 0 },
            { code: '1201', name: 'Persediaan Buah', type: 'asset', debit: 75000000, credit: 0 },
            { code: '2101', name: 'Hutang Usaha', type: 'liability', debit: 0, credit: 35000000 },
            { code: '3101', name: 'Modal Pemilik', type: 'equity', debit: 0, credit: 200000000 },
            { code: '4101', name: 'Penjualan Buah', type: 'revenue', debit: 0, credit: 125000000 },
            { code: '5101', name: 'Beban Gaji', type: 'expense', debit: 15000000, credit: 0 },
            { code: '5102', name: 'Beban Listrik', type: 'expense', debit: 2500000, credit: 0 },
        ];

        function loadAccounts() {
            const assetDiv = document.getElementById('asset-accounts');
            const liabilityDiv = document.getElementById('liability-accounts');
            const equityDiv = document.getElementById('equity-accounts');
            const revenueDiv = document.getElementById('revenue-accounts');
            const expenseDiv = document.getElementById('expense-accounts');

            [assetDiv, liabilityDiv, equityDiv, revenueDiv, expenseDiv].forEach(div => div.innerHTML = '');

            let totalDebit = 0;
            let totalCredit = 0;

            accounts.forEach(account => {
                const row = `
                    <div style="display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #eee;">
                        <div>
                            <span class="account-code">${account.code}</span>
                            <span>${account.name}</span>
                        </div>
                        <div>
                            <span class="debit">${account.debit > 0 ? 'Rp ' + account.debit.toLocaleString('id-ID') : ''}</span>
                            <span class="kredit">${account.credit > 0 ? 'Rp ' + account.credit.toLocaleString('id-ID') : ''}</span>
                        </div>
                    </div>
                `;

                if (account.type === 'asset') assetDiv.innerHTML += row;
                if (account.type === 'liability') liabilityDiv.innerHTML += row;
                if (account.type === 'equity') equityDiv.innerHTML += row;
                if (account.type === 'revenue') revenueDiv.innerHTML += row;
                if (account.type === 'expense') expenseDiv.innerHTML += row;

                totalDebit += account.debit;
                totalCredit += account.credit;
            });

            document.getElementById('total-debit').textContent = 'Rp ' + totalDebit.toLocaleString('id-ID');
            document.getElementById('total-kredit').textContent = 'Rp ' + totalCredit.toLocaleString('id-ID');
            document.getElementById('balance-diff').textContent = 'Rp ' + Math.abs(totalDebit - totalCredit).toLocaleString('id-ID');
        }

        function applyFilter() {
            alert('Filter diterapkan!');
            loadAccounts();
        }

        function printReport() {
            window.print();
        }

        function exportToExcel() {
            alert('Data berhasil diexport ke Excel!');
        }

        function showDetailModal() {
            alert('Modal detail transaksi akan ditampilkan di sini');
        }

        // Initial load
        loadAccounts();
    </script>
</body>
</html>