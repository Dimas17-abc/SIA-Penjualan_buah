<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function dashboard(Request $request)
    {
        try {
            // Periode default: bulan ini
            $startDate = $request->start_date ?? date('Y-m-01');
            $endDate = $request->end_date ?? date('Y-m-d');
            
            // ============ STATISTIK UTAMA ============
            
            // Total Penjualan
            $totalPenjualan = Penjualan::where('status', 'selesai')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('grand_total') ?? 0;
            
            // Total Transaksi
            $totalTransaksi = Penjualan::where('status', 'selesai')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->count();
            
            // Total Pelanggan Terdaftar (SEMUA pelanggan di sistem)
            $totalPelangganTerdaftar = Pelanggan::count();
            
            // Total Pelanggan Aktif (yang melakukan transaksi dalam periode)
            $totalPelangganAktif = Pelanggan::whereHas('penjualans', function($q) use ($startDate, $endDate) {
                $q->where('status', 'selesai')
                  ->whereBetween('tanggal', [$startDate, $endDate]);
            })->count();
            
            // Total Produk Terjual
            $totalProdukTerjual = DB::table('penjualan_details')
                ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->sum('penjualan_details.jumlah') ?? 0;
            
            // Piutang
            $totalPiutang = Pelanggan::sum('saldo_piutang') ?? 0;
            $pelangganBerpiutang = Pelanggan::where('saldo_piutang', '>', 0)->count();
            
            // Laba Kotor
            $pendapatan = Penjualan::where('status', 'selesai')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->sum('grand_total') ?? 0;
            
            // HPP (Harga Pokok Penjualan) - Total investasi buah yang terjual
            $hpp = DB::table('penjualan_details')
                ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->sum(DB::raw('penjualan_details.jumlah * produks.harga_beli')) ?? 0;
            
            $labaKotor = $pendapatan - $hpp;
            $marginLaba = $pendapatan > 0 ? round(($labaKotor / $pendapatan * 100), 2) : 0;
            
            // ============ TAMBAHAN ============
            
            // Total nilai stok saat ini (investasi buah yang belum terjual)
            $totalNilaiStok = Produk::sum(DB::raw('stok * harga_beli')) ?? 0;
            
            // Total stok tersedia
            $totalStokTersedia = Produk::sum('stok') ?? 0;
            
            // Rata-rata harga beli per buah dari stok saat ini
            $rataHargaBeli = $totalStokTersedia > 0 ? round($totalNilaiStok / $totalStokTersedia, 0) : 0;
            
            // Rasio HPP terhadap penjualan
            $rasioHPP = $pendapatan > 0 ? round(($hpp / $pendapatan * 100), 2) : 0;
            
            // ============ DATA UNTUK GRAFIK ============
            
            // Grafik Penjualan vs Laba Kotor
            $salesProfitChartData = $this->getSalesProfitChartData($startDate, $endDate);
            
            // Grafik Tipe Pelanggan
            $customerTypeData = $this->getCustomerTypeData();
            
            // ============ TOP DATA ============
            
            // Top 5 Produk Terlaris dengan HPP
            $topProduk = DB::table('penjualan_details')
                ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->select(
                    'produks.nama_produk',
                    DB::raw('SUM(penjualan_details.jumlah) as total_terjual'),
                    DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan'),
                    DB::raw('SUM(penjualan_details.jumlah * produks.harga_beli) as total_hpp')
                )
                ->groupBy('produks.nama_produk')
                ->orderByDesc('total_terjual')
                ->limit(5)
                ->get();
            
            // Top 5 Pelanggan
            $topPelanggan = DB::table('pelanggans')
                ->join('penjualans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->select(
                    'pelanggans.nama_pelanggan',
                    'pelanggans.tipe',
                    DB::raw('COUNT(penjualans.id) as total_transaksi'),
                    DB::raw('SUM(penjualans.grand_total) as total_belanja')
                )
                ->groupBy('pelanggans.nama_pelanggan', 'pelanggans.tipe')
                ->orderByDesc('total_belanja')
                ->limit(5)
                ->get();
            
            // Stok Rendah
            $lowStockProducts = Produk::whereRaw('stok <= stok_minimum')
                ->orderBy('stok')
                ->limit(5)
                ->get();
            
            // Piutang Tertinggi
            $topPiutang = Pelanggan::where('saldo_piutang', '>', 0)
                ->orderByDesc('saldo_piutang')
                ->limit(5)
                ->get();
            
            // ============ TRANSAKSI TERBARU ============
            
            $latestTransactions = Penjualan::with(['pelanggan', 'user'])
                ->where('status', 'selesai')
                ->whereBetween('tanggal', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();
            
            // ============ STATISTIK PER TIPE PELANGGAN ============
            
            $statsByCustomerType = DB::table('pelanggans')
                ->leftJoin('penjualans', function($join) use ($startDate, $endDate) {
                    $join->on('pelanggans.id', '=', 'penjualans.pelanggan_id')
                         ->where('penjualans.status', 'selesai')
                         ->whereBetween('penjualans.tanggal', [$startDate, $endDate]);
                })
                ->select(
                    'pelanggans.tipe',
                    DB::raw('COUNT(DISTINCT pelanggans.id) as total_pelanggan'),
                    DB::raw('COUNT(penjualans.id) as total_transaksi'),
                    DB::raw('COALESCE(SUM(penjualans.grand_total), 0) as total_belanja')
                )
                ->groupBy('pelanggans.tipe')
                ->get();
            
            return view('laporan.dashboard', compact(
                // Statistik Utama
                'totalPenjualan',
                'totalTransaksi',
                'totalPelangganTerdaftar', // DITAMBAHKAN
                'totalPelangganAktif',
                'totalProdukTerjual',
                'totalPiutang',
                'pelangganBerpiutang',
                'labaKotor',
                'marginLaba',
                'hpp',
                'rasioHPP',
                
                // Data Stok
                'totalNilaiStok',
                'totalStokTersedia',
                'rataHargaBeli',
                
                // Data Grafik
                'salesProfitChartData',
                'customerTypeData',
                
                // Top Data
                'topProduk',
                'topPelanggan',
                'lowStockProducts',
                'topPiutang',
                
                // Transaksi
                'latestTransactions',
                
                // Stats
                'statsByCustomerType',
                
                // Periode
                'startDate',
                'endDate'
            ));
            
        } catch (\Exception $e) {
            // Fallback data untuk menghindari error
            return view('laporan.dashboard', [
                'totalPenjualan' => 0,
                'totalTransaksi' => 0,
                'totalPelangganTerdaftar' => 0,
                'totalPelangganAktif' => 0,
                'totalProdukTerjual' => 0,
                'totalPiutang' => 0,
                'pelangganBerpiutang' => 0,
                'labaKotor' => 0,
                'marginLaba' => 0,
                'hpp' => 0,
                'rasioHPP' => 0,
                'totalNilaiStok' => 0,
                'totalStokTersedia' => 0,
                'rataHargaBeli' => 0,
                'salesProfitChartData' => ['labels' => [], 'sales' => [], 'profit' => []],
                'customerTypeData' => ['labels' => [], 'data' => []],
                'topProduk' => collect([]),
                'topPelanggan' => collect([]),
                'lowStockProducts' => collect([]),
                'topPiutang' => collect([]),
                'latestTransactions' => collect([]),
                'statsByCustomerType' => collect([]),
                'startDate' => $startDate ?? date('Y-m-01'),
                'endDate' => $endDate ?? date('Y-m-d'),
            ]);
        }
    }

    // Method untuk mendapatkan data grafik Penjualan vs Laba Kotor
    private function getSalesProfitChartData($startDate, $endDate)
    {
        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            $diffInDays = $start->diffInDays($end);

            $labels = [];
            $salesData = [];
            $profitData = [];

            if ($diffInDays <= 31) {
                // Grafik harian
                for ($date = $start; $date->lte($end); $date->addDay()) {
                    $tanggal = $date->format('Y-m-d');
                    
                    // Penjualan
                    $sales = Penjualan::whereDate('tanggal', $tanggal)
                        ->where('status', 'selesai')
                        ->sum('grand_total') ?? 0;
                    
                    // HPP
                    $hpp = DB::table('penjualan_details')
                        ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                        ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                        ->whereDate('penjualans.tanggal', $tanggal)
                        ->where('penjualans.status', 'selesai')
                        ->sum(DB::raw('penjualan_details.jumlah * produks.harga_beli')) ?? 0;
                    
                    // Laba Kotor
                    $profit = $sales - $hpp;
                    
                    $labels[] = $date->format('d/m');
                    $salesData[] = $sales;
                    $profitData[] = $profit;
                }
            } else {
                // Grafik mingguan
                $current = $start->copy();
                $weekNumber = 1;
                
                while ($current->lte($end)) {
                    $weekEnd = $current->copy()->addDays(6);
                    if ($weekEnd->gt($end)) {
                        $weekEnd = $end;
                    }
                    
                    // Penjualan
                    $sales = Penjualan::whereBetween('tanggal', [$current->format('Y-m-d'), $weekEnd->format('Y-m-d')])
                        ->where('status', 'selesai')
                        ->sum('grand_total') ?? 0;
                    
                    // HPP
                    $hpp = DB::table('penjualan_details')
                        ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                        ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                        ->whereBetween('penjualans.tanggal', [$current->format('Y-m-d'), $weekEnd->format('Y-m-d')])
                        ->where('penjualans.status', 'selesai')
                        ->sum(DB::raw('penjualan_details.jumlah * produks.harga_beli')) ?? 0;
                    
                    // Laba Kotor
                    $profit = $sales - $hpp;
                    
                    $labels[] = "Minggu " . $weekNumber;
                    $salesData[] = $sales;
                    $profitData[] = $profit;
                    
                    $current->addDays(7);
                    $weekNumber++;
                }
            }

            return [
                'labels' => $labels,
                'sales' => $salesData,
                'profit' => $profitData
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'sales' => [],
                'profit' => []
            ];
        }
    }

    public function penjualan(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'user', 'details.produk'])
            ->where('status', 'selesai')
            ->orderBy('tanggal', 'desc');

        // Filter tanggal
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        if ($startDate && $endDate) {
            $query->whereBetween('tanggal', [$startDate, $endDate]);
        }

        $penjualans = $query->paginate(20);
        
        // Hitung statistik
        $totalPenjualan = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->sum('grand_total');
        
        $totalTransaksi = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->count();
            
        // Data untuk grafik
        $salesChartData = $this->getSalesChartData($startDate, $endDate);
        $categoryChartData = $this->getCategoryChartData($startDate, $endDate);

        return view('laporan.penjualan', compact(
            'penjualans',
            'totalPenjualan',
            'totalTransaksi',
            'salesChartData',
            'categoryChartData',
            'startDate',
            'endDate'
        ));
    }

    public function produk(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');

        // Query produk dengan statistik
        $query = Produk::query();
        
        // Filter kategori jika ada
        if ($request->filled('category_id')) {
            $query->where('kategori_id', $request->category_id);
        }
        
        // Filter stok jika ada
        if ($request->filled('stock_filter')) {
            $filter = $request->stock_filter;
            if ($filter == 'low') {
                $query->whereRaw('stok <= stok_minimum');
            } elseif ($filter == 'enough') {
                $query->whereRaw('stok > stok_minimum AND stok <= (stok_minimum * 2)');
            } elseif ($filter == 'full') {
                $query->whereRaw('stok > (stok_minimum * 2)');
            }
        }

        $produks = $query->orderBy('nama_produk')->paginate(20);

        // Total statistik
        $totalProducts = Produk::count();
        $activeProducts = Produk::where('aktif', true)->count();
        $totalStockValue = Produk::sum(DB::raw('stok * harga_beli'));
        $lowStockProducts = Produk::whereRaw('stok <= stok_minimum')->count();
        
        // Produk terlaris untuk periode ini
        $bestSeller = DB::table('penjualan_details')
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
            ->where('penjualans.status', 'selesai')
            ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
            ->select(
                'produks.nama_produk',
                DB::raw('SUM(penjualan_details.jumlah) as total_terjual')
            )
            ->groupBy('produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->first();

        // Data untuk grafik
        $topProductsData = $this->getTopProductsData($startDate, $endDate);
        $stockDistributionData = $this->getStockDistributionData();

        return view('laporan.produk', compact(
            'produks',
            'totalProducts',
            'activeProducts',
            'totalStockValue',
            'lowStockProducts',
            'bestSeller',
            'topProductsData',
            'stockDistributionData',
            'startDate',
            'endDate'
        ));
    }

    public function pelanggan(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        $typeFilter = $request->type;
        $debtFilter = $request->debt;

        $query = Pelanggan::query();

        // Filter tipe
        if ($typeFilter) {
            $query->where('tipe', $typeFilter);
        }

        // Filter piutang
        if ($debtFilter == 'yes') {
            $query->where('saldo_piutang', '>', 0);
        } elseif ($debtFilter == 'no') {
            $query->where('saldo_piutang', '<=', 0);
        }

        // Tambahkan statistik
        $query->withCount(['penjualans as total_transaksi' => function($query) use ($startDate, $endDate) {
            $query->where('status', 'selesai')
                  ->whereBetween('tanggal', [$startDate, $endDate]);
        }])
        ->withSum(['penjualans as total_belanja' => function($query) use ($startDate, $endDate) {
            $query->where('status', 'selesai')
                  ->whereBetween('tanggal', [$startDate, $endDate]);
        }], 'grand_total')
        ->orderByDesc('total_belanja');

        $pelanggans = $query->paginate(20);

        // Hitung statistik
        $totalCustomers = Pelanggan::count();
        
        $customerBreakdown = [
            'retail' => Pelanggan::where('tipe', 'retail')->count(),
            'reseller' => Pelanggan::where('tipe', 'reseller')->count(),
            'grosir' => Pelanggan::where('tipe', 'grosir')->count(),
        ];
        
        $totalTransactions = Pelanggan::whereHas('penjualans', function($q) use ($startDate, $endDate) {
            $q->where('status', 'selesai')
              ->whereBetween('tanggal', [$startDate, $endDate]);
        })->count();
        
        $totalDebt = Pelanggan::where('saldo_piutang', '>', 0)->sum('saldo_piutang');
        $debtCustomers = Pelanggan::where('saldo_piutang', '>', 0)->count();
        
        // Pelanggan terbaik
        $topCustomer = Pelanggan::withSum(['penjualans as total_belanja' => function($query) use ($startDate, $endDate) {
            $query->where('status', 'selesai')
                  ->whereBetween('tanggal', [$startDate, $endDate]);
        }], 'grand_total')
        ->orderByDesc('total_belanja')
        ->first();

        // Data untuk grafik
        $customerTypeData = $this->getCustomerTypeData();
        $topCustomersData = $this->getTopCustomersData($startDate, $endDate);

        return view('laporan.pelanggan', compact(
            'pelanggans',
            'totalCustomers',
            'customerBreakdown',
            'totalTransactions',
            'totalDebt',
            'debtCustomers',
            'topCustomer',
            'customerTypeData',
            'topCustomersData',
            'startDate',
            'endDate'
        ));
    }

    public function keuangan(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');

        // Pendapatan dari penjualan
        $pendapatan = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->sum('grand_total');

        // HPP (Harga Pokok Penjualan)
        $hpp = DB::table('penjualan_details')
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
            ->where('penjualans.status', 'selesai')
            ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
            ->sum(DB::raw('penjualan_details.jumlah * produks.harga_beli'));

        // Diskon yang diberikan
        $totalDiskon = Penjualan::where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->sum('diskon');

        // Piutang
        $piutangAwal = Penjualan::where('status', 'piutang')
            ->whereDate('tanggal', '<', $startDate)
            ->sum(DB::raw('grand_total - uang_dibayar'));

        $piutangBertambah = Penjualan::where('status', 'piutang')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->sum('grand_total');

        $piutangDibayar = Penjualan::where('status', 'piutang')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->sum('uang_dibayar');

        $piutangAkhir = $piutangAwal + $piutangBertambah - $piutangDibayar;

        // Laba Kotor
        $labaKotor = $pendapatan - $hpp;

        // Ringkasan
        $ringkasan = [
            'pendapatan' => $pendapatan,
            'hpp' => $hpp,
            'laba_kotor' => $labaKotor,
            'diskon' => $totalDiskon,
            'piutang_awal' => $piutangAwal,
            'piutang_bertambah' => $piutangBertambah,
            'piutang_dibayar' => $piutangDibayar,
            'piutang_akhir' => $piutangAkhir,
            'margin_laba' => $pendapatan > 0 ? round(($labaKotor / $pendapatan * 100), 2) : 0,
        ];

        // Data untuk grafik
        $grafikPenjualan = $this->getGrafikPenjualan($startDate, $endDate);

        return view('laporan.keuangan', compact(
            'ringkasan',
            'grafikPenjualan',
            'startDate',
            'endDate'
        ));
    }

    // ==================== PRIVATE METHODS ====================

    private function getSalesChartData($startDate, $endDate)
    {
        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            $diffInDays = $start->diffInDays($end);

            $labels = [];
            $data = [];

            if ($diffInDays <= 31) {
                // Grafik harian
                for ($date = $start; $date->lte($end); $date->addDay()) {
                    $tanggal = $date->format('Y-m-d');
                    $total = Penjualan::whereDate('tanggal', $tanggal)
                        ->where('status', 'selesai')
                        ->sum('grand_total') ?? 0;
                    
                    $labels[] = $date->format('d/m');
                    $data[] = $total;
                }
            } else {
                // Grafik mingguan
                $current = $start->copy();
                while ($current->lte($end)) {
                    $weekEnd = $current->copy()->addDays(6);
                    if ($weekEnd->gt($end)) {
                        $weekEnd = $end;
                    }
                    
                    $total = Penjualan::whereBetween('tanggal', [$current->format('Y-m-d'), $weekEnd->format('Y-m-d')])
                        ->where('status', 'selesai')
                        ->sum('grand_total') ?? 0;
                    
                    $labels[] = $current->format('d/m') . ' - ' . $weekEnd->format('d/m');
                    $data[] = $total;
                    
                    $current->addDays(7);
                }
            }

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'data' => []
            ];
        }
    }

    private function getCategoryChartData($startDate, $endDate)
    {
        try {
            $categories = DB::table('penjualan_details')
                ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                ->join('kategoris', 'produks.kategori_id', '=', 'kategoris.id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->select(
                    'kategoris.nama_kategori as kategori',
                    DB::raw('SUM(penjualan_details.subtotal) as total')
                )
                ->groupBy('kategoris.nama_kategori')
                ->orderByDesc('total')
                ->get();

            $labels = $categories->pluck('kategori')->toArray();
            $data = $categories->pluck('total')->toArray();

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'data' => []
            ];
        }
    }

    private function getTopProductsData($startDate, $endDate, $limit = 10)
    {
        try {
            $products = DB::table('penjualan_details')
                ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->select(
                    'produks.nama_produk',
                    DB::raw('SUM(penjualan_details.jumlah) as total_terjual')
                )
                ->groupBy('produks.nama_produk')
                ->orderByDesc('total_terjual')
                ->limit($limit)
                ->get();

            $labels = $products->pluck('nama_produk')->toArray();
            $data = $products->pluck('total_terjual')->toArray();

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'data' => []
            ];
        }
    }

    private function getStockDistributionData()
    {
        try {
            $total = Produk::count();
            $low = Produk::whereRaw('stok <= stok_minimum')->count();
            $enough = Produk::whereRaw('stok > stok_minimum AND stok <= (stok_minimum * 2)')->count();
            $full = Produk::whereRaw('stok > (stok_minimum * 2)')->count();

            return [
                'labels' => ['Stok Rendah', 'Stok Cukup', 'Stok Penuh'],
                'data' => [$low, $enough, $full]
            ];
        } catch (\Exception $e) {
            return [
                'labels' => ['Stok Rendah', 'Stok Cukup', 'Stok Penuh'],
                'data' => [0, 0, 0]
            ];
        }
    }

    private function getCustomerTypeData()
    {
        try {
            $retail = Pelanggan::where('tipe', 'retail')->count();
            $reseller = Pelanggan::where('tipe', 'reseller')->count();
            $grosir = Pelanggan::where('tipe', 'grosir')->count();

            return [
                'labels' => ['Retail', 'Reseller', 'Grosir'],
                'data' => [$retail, $reseller, $grosir]
            ];
        } catch (\Exception $e) {
            return [
                'labels' => ['Retail', 'Reseller', 'Grosir'],
                'data' => [0, 0, 0]
            ];
        }
    }

    private function getTopCustomersData($startDate, $endDate, $limit = 10)
    {
        try {
            $customers = DB::table('pelanggans')
                ->join('penjualans', 'pelanggans.id', '=', 'penjualans.pelanggan_id')
                ->where('penjualans.status', 'selesai')
                ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                ->select(
                    'pelanggans.nama_pelanggan',
                    DB::raw('SUM(penjualans.grand_total) as total_belanja')
                )
                ->groupBy('pelanggans.nama_pelanggan')
                ->orderByDesc('total_belanja')
                ->limit($limit)
                ->get();

            $labels = $customers->pluck('nama_pelanggan')->toArray();
            $data = $customers->pluck('total_belanja')->toArray();

            return [
                'labels' => $labels,
                'data' => $data
            ];
        } catch (\Exception $e) {
            return [
                'labels' => [],
                'data' => []
            ];
        }
    }

    private function getGrafikPenjualan($startDate, $endDate)
    {
        try {
            $start = Carbon::parse($startDate);
            $end = Carbon::parse($endDate);
            $diffInDays = $start->diffInDays($end);

            $data = [];

            if ($diffInDays <= 31) {
                // Grafik harian
                for ($date = $start; $date->lte($end); $date->addDay()) {
                    $tanggal = $date->format('Y-m-d');
                    $total = Penjualan::whereDate('tanggal', $tanggal)
                        ->where('status', 'selesai')
                        ->sum('grand_total') ?? 0;
                    
                    $data[] = [
                        'label' => $date->format('d/m'),
                        'value' => $total
                    ];
                }
            } else {
                // Grafik bulanan
                $current = $start->copy()->startOfMonth();
                
                while ($current->lte($end)) {
                    $total = Penjualan::whereYear('tanggal', $current->year)
                        ->whereMonth('tanggal', $current->month)
                        ->where('status', 'selesai')
                        ->sum('grand_total') ?? 0;
                    
                    $data[] = [
                        'label' => $current->format('M Y'),
                        'value' => $total
                    ];
                    
                    $current->addMonth();
                }
            }

            return $data;
        } catch (\Exception $e) {
            return [];
        }
    }

    // Export ke PDF atau Excel
    public function exportPenjualan(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');

        $penjualans = Penjualan::with(['pelanggan', 'user', 'details'])
            ->where('status', 'selesai')
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $penjualans,
            'period' => "$startDate s/d $endDate"
        ]);
    }

    public function exportDashboard(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        // Collect all data untuk export
        $data = [
            'period' => "$startDate s/d $endDate",
            'generated_at' => now()->format('Y-m-d H:i:s'),
            'stats' => [
                'total_penjualan' => Penjualan::where('status', 'selesai')
                    ->whereBetween('tanggal', [$startDate, $endDate])
                    ->sum('grand_total'),
                'total_transaksi' => Penjualan::where('status', 'selesai')
                    ->whereBetween('tanggal', [$startDate, $endDate])
                    ->count(),
                'total_hpp' => DB::table('penjualan_details')
                    ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                    ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
                    ->where('penjualans.status', 'selesai')
                    ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                    ->sum(DB::raw('penjualan_details.jumlah * produks.harga_beli')),
                'total_produk_terjual' => DB::table('penjualan_details')
                    ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
                    ->where('penjualans.status', 'selesai')
                    ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
                    ->sum('penjualan_details.jumlah'),
                'total_pelanggan_terdaftar' => Pelanggan::count(),
                'total_piutang' => Pelanggan::sum('saldo_piutang'),
            ]
        ];
        
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => 'Data dashboard siap untuk diexport'
        ]);
    }
}