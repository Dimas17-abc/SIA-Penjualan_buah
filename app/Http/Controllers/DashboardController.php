<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        
        // Data untuk statistik box
        $total_penjualan_hari_ini = $this->getTotalPenjualanHariIni();
        $total_transaksi_hari_ini = $this->getTotalTransaksiHariIni();
        $total_pelanggan = Pelanggan::count();
        $produk_stok_minimum = Produk::whereColumn('stok', '<=', 'stok_minimum')->count();
        $produk_habis = Produk::where('stok', 0)->count();
        
        // Grafik penjualan 30 hari terakhir
        $grafik_penjualan = $this->getGrafikPenjualan30Hari();
        
        // Produk terlaris 30 hari
        $produk_terlaris = $this->getProdukTerlaris30Hari();
        
        // Penjualan terbaru
        $penjualan_terbaru = Penjualan::with('pelanggan', 'user')
            ->where('status', 'selesai')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.index', compact(
            'total_penjualan_hari_ini',
            'total_transaksi_hari_ini',
            'total_pelanggan',
            'produk_stok_minimum',
            'produk_habis',
            'grafik_penjualan',
            'produk_terlaris',
            'penjualan_terbaru'
        ));
    }

    private function getTotalPenjualanHariIni()
    {
        return Penjualan::whereDate('tanggal', today())
            ->where('status', 'selesai')
            ->sum('grand_total');
    }

    private function getTotalTransaksiHariIni()
    {
        return Penjualan::whereDate('tanggal', today())
            ->where('status', 'selesai')
            ->count();
    }

    private function getGrafikPenjualan30Hari()
    {
        $startDate = Carbon::now()->subDays(30);
        $endDate = Carbon::now();
        
        // Ambil data penjualan 30 hari terakhir
        $penjualan = Penjualan::whereDate('tanggal', '>=', $startDate)
            ->where('status', 'selesai')
            ->select(
                DB::raw('DATE(tanggal) as date'),
                DB::raw('SUM(grand_total) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->pluck('total', 'date');

        // Buat array untuk 30 hari terakhir
        $dates = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->format('Y-m-d');
            $dates[$date] = $penjualan[$date] ?? 0;
        }

        return collect($dates);
    }

    private function getProdukTerlaris30Hari()
    {
        $startDate = Carbon::now()->subDays(30);
        
        // Perhatikan: Sesuaikan nama tabel dan kolom sesuai database Anda
        // Jika menggunakan penjualan_details (plural) atau penjualan_detail (singular)
        return DB::table('penjualan_details') // Ganti dengan 'penjualan_detail' jika singular
            ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id') // Ganti dengan 'produk' jika singular
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id') // Ganti dengan 'penjualan' jika singular
            ->where('penjualans.status', 'selesai')
            ->whereDate('penjualans.tanggal', '>=', $startDate)
            ->select(
                'produks.nama_produk',
                DB::raw('SUM(penjualan_details.jumlah) as total_terjual'), // Ganti 'jumlah' dengan 'kuantitas' jika perlu
                DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan')
            )
            ->groupBy('penjualan_details.produk_id', 'produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();
    }
    
    // Versi alternatif jika nama tabel singular
    private function getProdukTerlaris30HariAlternatif()
    {
        $startDate = Carbon::now()->subDays(30);
        
        return DB::table('penjualan_detail') // tabel singular
            ->join('produk', 'penjualan_detail.produk_id', '=', 'produk.id') // tabel singular
            ->join('penjualan', 'penjualan_detail.penjualan_id', '=', 'penjualan.id') // tabel singular
            ->where('penjualan.status', 'selesai')
            ->whereDate('penjualan.tanggal', '>=', $startDate)
            ->select(
                'produk.nama_produk',
                DB::raw('SUM(penjualan_detail.kuantitas) as total_terjual'), // kolom 'kuantitas'
                DB::raw('SUM(penjualan_detail.subtotal) as total_pendapatan')
            )
            ->groupBy('penjualan_detail.produk_id', 'produk.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();
    }
}