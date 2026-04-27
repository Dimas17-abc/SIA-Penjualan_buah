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
    public function penjualan(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'user', 'details'])
            ->where('status', 'selesai')
            ->orderBy('tanggal', 'desc');

        // Filter tanggal
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');
        
        $query->whereBetween('tanggal', [$startDate, $endDate]);

        $penjualans = $query->get();
        
        $totalPenjualan = $penjualans->sum('grand_total');
        $totalTransaksi = $penjualans->count();
        $totalItem = $penjualans->sum(function($penjualan) {
            return $penjualan->details->sum('jumlah');
        });

        return view('laporan.penjualan', compact(
            'penjualans',
            'totalPenjualan',
            'totalTransaksi',
            'totalItem',
            'startDate',
            'endDate'
        ));
    }

    public function produk(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');

        $produks = DB::table('penjualan_details')
            ->join('produks', 'penjualan_details.produk_id', '=', 'produks.id')
            ->join('penjualans', 'penjualan_details.penjualan_id', '=', 'penjualans.id')
            ->where('penjualans.status', 'selesai')
            ->whereBetween('penjualans.tanggal', [$startDate, $endDate])
            ->select(
                'produks.id',
                'produks.kode_produk',
                'produks.nama_produk',
                'produks.harga_beli',
                'produks.harga_jual',
                DB::raw('SUM(penjualan_details.jumlah) as total_terjual'),
                DB::raw('SUM(penjualan_details.subtotal) as total_pendapatan'),
                DB::raw('SUM(penjualan_details.jumlah * produks.harga_beli) as total_hpp'),
                DB::raw('SUM(penjualan_details.subtotal - (penjualan_details.jumlah * produks.harga_beli)) as total_laba')
            )
            ->groupBy(
                'produks.id',
                'produks.kode_produk',
                'produks.nama_produk',
                'produks.harga_beli',
                'produks.harga_jual'
            )
            ->orderByDesc('total_terjual')
            ->get();

        $totalPendapatan = $produks->sum('total_pendapatan');
        $totalLaba = $produks->sum('total_laba');

        return view('laporan.produk', compact(
            'produks',
            'totalPendapatan',
            'totalLaba',
            'startDate',
            'endDate'
        ));
    }

    public function pelanggan(Request $request)
    {
        $startDate = $request->start_date ?? date('Y-m-01');
        $endDate = $request->end_date ?? date('Y-m-d');

        $pelanggans = Pelanggan::withCount(['penjualan as total_transaksi' => function($query) use ($startDate, $endDate) {
            $query->where('status', 'selesai')
                  ->whereBetween('tanggal', [$startDate, $endDate]);
        }])
        ->withSum(['penjualan as total_belanja' => function($query) use ($startDate, $endDate) {
            $query->where('status', 'selesai')
                  ->whereBetween('tanggal', [$startDate, $endDate]);
        }], 'grand_total')
        ->orderByDesc('total_belanja')
        ->get();

        $totalBelanjaSemua = $pelanggans->sum('total_belanja');

        return view('laporan.pelanggan', compact(
            'pelanggans',
            'totalBelanjaSemua',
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
            'margin_laba' => $pendapatan > 0 ? ($labaKotor / $pendapatan * 100) : 0,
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

    private function getGrafikPenjualan($startDate, $endDate)
    {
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
                    ->sum('grand_total');
                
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
                    ->sum('grand_total');
                
                $data[] = [
                    'label' => $current->format('M Y'),
                    'value' => $total
                ];
                
                $current->addMonth();
            }
        }

        return $data;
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

        // Untuk export PDF, bisa menggunakan library seperti DomPDF
        // return view('laporan.export.penjualan-pdf', compact('penjualans', 'startDate', 'endDate'));
        
        return response()->json([
            'success' => true,
            'data' => $penjualans,
            'period' => "$startDate s/d $endDate"
        ]);
    }

    
}