<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba Rugi - SIA Penjualan Buah</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f8f9fa;
            color: #333;
        }
        .container {
            max-width: 900px;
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
        .company-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 5px;
        }
        .report-title {
            font-size: 28px;
            margin: 10px 0;
        }
        .period {
            font-size: 16px;
            opacity: 0.9;
            margin-top: 10px;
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
        .report-content {
            padding: 30px;
        }
        .section {
            margin-bottom: 30px;
        }
        .section-title {
            color: #2c3e50;
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
            margin-bottom: 20px;
            font-size: 20px;
        }
        .income-item, .expense-item {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #eee;
        }
        .income-item:hover, .expense-item:hover {
            background-color: #f8f9fa;
        }
        .item-label {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .item-code {
            font-family: 'Courier New', monospace;
            background: #f1f8e9;
            padding: 2px 8px;
            border-radius: 4px;
            font-size: 0.85em;
            color: #5a6268;
        }
        .item-amount {
            font-weight: 600;
            text-align: right;
        }
        .positive {
            color: #2e7d32;
        }
        .negative {
            color: #c62828;
        }
        .subtotal {
            font-weight: bold;
            background-color: #e8f5e9;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
            display: flex;
            justify-content: space-between;
        }
        .total {
            font-size: 18px;
            font-weight: bold;
            background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
            padding: 20px;
            border-radius: 8px;
            margin-top: 30px;
            display: flex;
            justify-content: space-between;
        }
        .profit {
            color: #2e7d32;
            font-size: 24px;
        }
        .loss {
            color: #c62828;
            font-size: 24px;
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
        .email-btn {
            background-color: #FF9800;
            color: white;
        }
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .comparison {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 15px;
            margin-top: 20px;
        }
        .comparison-title {
            font-weight: bold;
            color: #856404;
            margin-bottom: 10px;
        }
        .chart-container {
            height: 300px;
            margin: 30px 0;
            background: #f8f9fa;
            border-radius: 8px;
            padding: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="company-name">TOKO BUAH SEGAR MURNI</div>
            <div class="report-title">LAPORAN LABA RUGI</div>
            <div class="period" id="current-period">Periode 1 Januari 2024 s/d 31 Januari 2024</div>
        </div>

        <div class="filters">
            <div class="filter-group">
                <label>Periode:</label>
                <select id="period-select">
                    <option value="2024-01">Januari 2024</option>
                    <option value="2024-02">Februari 2024</option>
                    <option value="2024-03">Maret 2024</option>
                    <option value="q1-2024">Q1 2024</option>
                    <option value="2024">Tahun 2024</option>
                </select>
            </div>
            <div class="filter-group">
                <label>Bandingkan dengan:</label>
                <select id="compare-select">
                    <option value="">Tidak ada</option>
                    <option value="prev-month">Bulan Sebelumnya</option>
                    <option value="prev-year">Tahun Sebelumnya</option>
                </select>
            </div>
            <button onclick="generateReport()">🔍 Tampilkan Laporan</button>
        </div>

        <div class="report-content">
            <div class="section">
                <div class="section-title">PENDAPATAN</div>
                <div id="revenue-items">
                    <!-- Revenue items will be loaded here -->
                </div>
                <div class="subtotal">
                    <div>Total Pendapatan</div>
                    <div class="item-amount positive" id="total-revenue">Rp 0</div>
                </div>
            </div>

            <div class="section">
                <div class="section-title">BEBAN (PENGELUARAN)</div>
                <div id="expense-items">
                    <!-- Expense items will be loaded here -->
                </div>
                <div class="subtotal">
                    <div>Total Beban</div>
                    <div class="item-amount negative" id="total-expense">Rp 0</div>
                </div>
            </div>

            <div class="total">
                <div>LABA / (RUGI) BERSIH</div>
                <div id="net-profit" class="profit">Rp 0</div>
            </div>

            <div class="comparison" id="comparison-section" style="display: none;">
                <div class="comparison-title">Perbandingan dengan Periode Sebelumnya</div>
                <div id="comparison-content"></div>
            </div>

            <div class="chart-container">
                <canvas id="profitChart"></canvas>
            </div>
        </div>

        <div class="actions">
            <button class="action-btn print-btn" onclick="printReport()">
                🖨️ Cetak Laporan
            </button>
            <button class="action-btn export-btn" onclick="exportToPDF()">
                📥 Export PDF
            </button>
            <button class="action-btn email-btn" onclick="sendEmail()">
                📧 Kirim Email
            </button>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Sample data
        const revenueData = [
            { code: '4101', name: 'Penjualan Buah', amount: 12500000 },
            { code: '4102', name: 'Penjualan Jus', amount: 3500000 },
            { code: '4103', name: 'Pendapatan Lain-lain', amount: 500000 }
        ];

        const expenseData = [
            { code: '5101', name: 'Beban Gaji', amount: 4500000 },
            { code: '5102', name: 'Beban Listrik & Air', amount: 750000 },
            { code: '5103', name: 'Beban Sewa Toko', amount: 2000000 },
            { code: '5104', name: 'Beban Transportasi', amount: 600000 },
            { code: '5105', name: 'Beban Perlengkapan', amount: 300000 },
            { code: '5106', name: 'Beban Pemasaran', amount: 400000 }
        ];

        let chart = null;

        function generateReport() {
            loadRevenueItems();
            loadExpenseItems();
            calculateTotals();
            updateChart();
            
            const compareSelect = document.getElementById('compare-select').value;
            if (compareSelect) {
                showComparison(compareSelect);
            }
        }

        function loadRevenueItems() {
            const container = document.getElementById('revenue-items');
            container.innerHTML = '';
            
            revenueData.forEach(item => {
                container.innerHTML += `
                    <div class="income-item">
                        <div class="item-label">
                            <span class="item-code">${item.code}</span>
                            <span>${item.name}</span>
                        </div>
                        <div class="item-amount positive">
                            Rp ${item.amount.toLocaleString('id-ID')}
                        </div>
                    </div>
                `;
            });
        }

        function loadExpenseItems() {
            const container = document.getElementById('expense-items');
            container.innerHTML = '';
            
            expenseData.forEach(item => {
                container.innerHTML += `
                    <div class="expense-item">
                        <div class="item-label">
                            <span class="item-code">${item.code}</span>
                            <span>${item.name}</span>
                        </div>
                        <div class="item-amount negative">
                            Rp ${item.amount.toLocaleString('id-ID')}
                        </div>
                    </div>
                `;
            });
        }

        function calculateTotals() {
            const totalRevenue = revenueData.reduce((sum, item) => sum + item.amount, 0);
            const totalExpense = expenseData.reduce((sum, item) => sum + item.amount, 0);
            const netProfit = totalRevenue - totalExpense;

            document.getElementById('total-revenue').textContent = 'Rp ' + totalRevenue.toLocaleString('id-ID');
            document.getElementById('total-expense').textContent = 'Rp ' + totalExpense.toLocaleString('id-ID');
            
            const netProfitElement = document.getElementById('net-profit');
            netProfitElement.textContent = 'Rp ' + Math.abs(netProfit).toLocaleString('id-ID');
            
            if (netProfit >= 0) {
                netProfitElement.className = 'profit';
                netProfitElement.textContent = 'Rp ' + netProfit.toLocaleString('id-ID');
            } else {
                netProfitElement.className = 'loss';
                netProfitElement.textContent = '(Rp ' + Math.abs(netProfit).toLocaleString('id-ID') + ')';
            }
        }

        function updateChart() {
            const ctx = document.getElementById('profitChart').getContext('2d');
            
            if (chart) {
                chart.destroy();
            }
            
            const totalRevenue = revenueData.reduce((sum, item) => sum + item.amount, 0);
            const totalExpense = expenseData.reduce((sum, item) => sum + item.amount, 0);
            
            chart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Pendapatan', 'Beban', 'Laba Bersih'],
                    datasets: [{
                        label: 'Jumlah (Rp)',
                        data: [totalRevenue, totalExpense, totalRevenue - totalExpense],
                        backgroundColor: [
                            'rgba(76, 175, 80, 0.7)',
                            'rgba(198, 40, 40, 0.7)',
                            'rgba(33, 150, 243, 0.7)'
                        ],
                        borderColor: [
                            'rgba(76, 175, 80, 1)',
                            'rgba(198, 40, 40, 1)',
                            'rgba(33, 150, 243, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toLocaleString('id-ID');
                                }
                            }
                        }
                    }
                }
            });
        }

        function showComparison(period) {
            const section = document.getElementById('comparison-section');
            const content = document.getElementById('comparison-content');
            
            let comparisonText = '';
            if (period === 'prev-month') {
                comparisonText = `
                    <div>• Pendapatan meningkat 15% dari bulan sebelumnya</div>
                    <div>• Beban menurun 5% dari bulan sebelumnya</div>
                    <div>• Laba bersih meningkat 25% dari bulan sebelumnya</div>
                `;
            } else if (period === 'prev-year') {
                comparisonText = `
                    <div>• Pendapatan meningkat 30% dari tahun lalu</div>
                    <div>• Beban meningkat 10% dari tahun lalu</div>
                    <div>• Laba bersih meningkat 45% dari tahun lalu</div>
                `;
            }
            
            content.innerHTML = comparisonText;
            section.style.display = 'block';
        }

        function printReport() {
            window.print();
        }

        function exportToPDF() {
            alert('Laporan berhasil diexport ke PDF!');
        }

        function sendEmail() {
            const email = prompt('Masukkan alamat email untuk mengirim laporan:');
            if (email) {
                alert(`Laporan akan dikirim ke ${email}`);
            }
        }

        // Initialize
        document.getElementById('current-period').textContent = 
            `Periode 1 Januari 2024 s/d 31 Januari 2024`;
        
        generateReport();
    </script>
</body>
</html>