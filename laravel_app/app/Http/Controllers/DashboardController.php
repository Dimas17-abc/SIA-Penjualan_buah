<?php

namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Data untuk dashboard
        $data = [
            'total_penjualan_hari_ini' => $this->getTotalPenjualanHariIni(),
            'total_transaksi_hari_ini' => $this->getTotalTransaksiHariIni(),
            'total_pelanggan' => Pelanggan::count(),
            'produk_stok_minimum' => Produk::whereColumn('stok', '<=', 'stok_minimum')->count(),
            'produk_habis' => Produk::where('stok', 0)->count(),
            
            // Grafik penjualan 7 hari terakhir
            'grafik_penjualan' => $this->getGrafikPenjualan(),
            
            // Produk terlaris
            'produk_terlaris' => $this->getProdukTerlaris(),
            
            // Penjualan terbaru
            'penjualan_terbaru' => Penjualan::with('pelanggan', 'user')
                ->where('status', 'selesai')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get(),
        ];

        return view('dashboard.index', $data);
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

    private function getGrafikPenjualan()
    {
        $dates = collect();
        for ($i = 6; $i >= 0; $i--) {
            $dates->put(now()->subDays($i)->format('Y-m-d'), 0);
        }

        $penjualan = Penjualan::whereDate('tanggal', '>=', now()->subDays(6))
            ->where('status', 'selesai')
            ->groupBy('date')
            ->orderBy('date')
            ->get([
                DB::raw('DATE(tanggal) as date'),
                DB::raw('SUM(grand_total) as total')
            ])
            ->pluck('total', 'date');

        return $dates->merge($penjualan);
    }

    private function getProdukTerlaris()
    {
        return DB::table('penjualan_details')
            ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->where('penjualans.status', 'selesai')
            ->whereDate('penjualans.tanggal', '>=', now()->subDays(30))
            ->select(
                'produks.nama_produk',
                DB::raw('SUM(penjualan_details.jumlah) as total_terjual'),
                DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan')
            )
            ->groupBy('penjualan_details.produk_id', 'produks.nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(10)
            ->get();
    }
}