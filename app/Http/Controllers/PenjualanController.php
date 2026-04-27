<?php
namespace App\Http\Controllers;

use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Produk;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $query = Penjualan::with(['pelanggan', 'user'])
            ->orderBy('created_at', 'desc');

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('tanggal', [
                $request->start_date,
                $request->end_date
            ]);
        }

        $penjualans = $query->paginate(20);

        return view('penjualan.index', compact('penjualans'));
    }

    public function create()
    {
        try {
            // Ambil produk dengan safe method
            $produks = Produk::where('aktif', true)
                ->where('stok', '>', 0)
                ->orderBy('nama_produk')
                ->get();
            
            $pelanggans = Pelanggan::all();
            $kodeTransaksi = 'PJ-' . date('Ymd') . '-' . str_pad(Penjualan::count() + 1, 4, '0', STR_PAD_LEFT);

            return view('penjualan.create', compact('produks', 'pelanggans', 'kodeTransaksi'));
            
        } catch (\Exception $e) {
            Log::error('Error in PenjualanController@create: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
            
            return view('penjualan.create', [
                'produks' => collect(),
                'pelanggans' => collect(),
                'kodeTransaksi' => 'PJ-' . date('Ymd') . '-0001'
            ]);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'nullable|exists:pelanggans,id',
            'tanggal' => 'required|date',
            'jenis_pembayaran' => 'required|in:tunai,kredit,transfer',
            'jatuh_tempo' => 'nullable|required_if:jenis_pembayaran,kredit|integer|min:1',
            'diskon' => 'nullable|numeric|min:0',
            'pajak' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string',
            'produk_id' => 'required|array',
            'produk_id.*' => 'exists:produks,id',
            'harga.*' => 'required|numeric|min:0',
            'jumlah.*' => 'required|integer|min:1',
            'diskon_item.*' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            // Hitung total
            $total = 0;
            $details = [];

            foreach ($request->produk_id as $index => $produkId) {
                $produk = Produk::find($produkId);
                $jumlah = $request->jumlah[$index];
                $harga = $request->harga[$index];
                $diskonItem = $request->diskon_item[$index] ?? 0;

                // Cek stok
                if ($produk->stok < $jumlah) {
                    throw new \Exception("Stok {$produk->nama_produk} tidak mencukupi. Stok tersedia: {$produk->stok}");
                }

                $subtotal = ($harga * $jumlah) - $diskonItem;
                $total += $subtotal;

                $details[] = [
                    'produk_id' => $produkId,
                    'harga' => $harga,
                    'jumlah' => $jumlah,
                    'diskon_item' => $diskonItem,
                    'subtotal' => $subtotal,
                ];

                // Kurangi stok
                $produk->decrement('stok', $jumlah);
            }

            // Hitung grand total
            $diskon = $request->diskon ?? 0;
            $pajak = $request->pajak ?? 0;
            $grandTotal = $total - $diskon + $pajak;

            // Tentukan status
            $status = 'selesai';
            if ($request->jenis_pembayaran == 'kredit') {
                $status = 'piutang';
                // Update saldo piutang pelanggan
                if ($request->pelanggan_id) {
                    $pelanggan = Pelanggan::find($request->pelanggan_id);
                    $pelanggan->increment('saldo_piutang', $grandTotal);
                }
            }

            // Buat transaksi penjualan
            $penjualan = Penjualan::create([
                'kode_transaksi' => 'PJ-' . date('YmdHis') . rand(100, 999),
                'pelanggan_id' => $request->pelanggan_id,
                'user_id' => auth()->id(),
                'tanggal' => $request->tanggal,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'jatuh_tempo' => $request->jatuh_tempo,
                'total' => $total,
                'diskon' => $diskon,
                'pajak' => $pajak,
                'grand_total' => $grandTotal,
                'uang_dibayar' => $request->uang_dibayar ?? ($request->jenis_pembayaran == 'tunai' ? $grandTotal : 0),
                'kembalian' => $request->kembalian ?? 0,
                'status' => $status,
                'catatan' => $request->catatan,
            ]);

            // Simpan detail penjualan
            foreach ($details as &$detail) {
                $detail['penjualan_id'] = $penjualan->id;
            }
            PenjualanDetail::insert($details);

            DB::commit();

            return redirect()->route('penjualan.show', $penjualan->id)
                ->with('success', 'Transaksi penjualan berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PenjualanController@store: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'user', 'details.produk'])
            ->findOrFail($id);

        return view('penjualan.show', compact('penjualan'));
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::with('details')->findOrFail($id);

        DB::beginTransaction();

        try {
            // Kembalikan stok
            foreach ($penjualan->details as $detail) {
                $produk = Produk::find($detail->produk_id);
                $produk->increment('stok', $detail->jumlah);
            }

            // Kurangi saldo piutang jika kredit
            if ($penjualan->status == 'piutang' && $penjualan->pelanggan_id) {
                $pelanggan = Pelanggan::find($penjualan->pelanggan_id);
                $pelanggan->decrement('saldo_piutang', $penjualan->grand_total);
            }

            $penjualan->delete();

            DB::commit();

            return redirect()->route('penjualan.index')
                ->with('success', 'Transaksi penjualan berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PenjualanController@destroy: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function printInvoice($id)
    {
        $penjualan = Penjualan::with(['pelanggan', 'user', 'details.produk'])
            ->findOrFail($id);

        return view('penjualan.invoice', compact('penjualan'));
    }

    public function bayarPiutang(Request $request, $id)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
        ]);

        $penjualan = Penjualan::findOrFail($id);

        DB::beginTransaction();

        try {
            $jumlahBayar = $request->jumlah_bayar;
            $sisaSebelumnya = $penjualan->grand_total - $penjualan->uang_dibayar;

            if ($jumlahBayar > $sisaSebelumnya) {
                throw new \Exception("Jumlah bayar melebihi sisa piutang.");
            }

            // Update uang dibayar
            $penjualan->increment('uang_dibayar', $jumlahBayar);

            // Kurangi saldo piutang pelanggan
            if ($penjualan->pelanggan_id) {
                $pelanggan = Pelanggan::find($penjualan->pelanggan_id);
                $pelanggan->decrement('saldo_piutang', $jumlahBayar);
            }

            // Update status jika sudah lunas
            if ($penjualan->uang_dibayar >= $penjualan->grand_total) {
                $penjualan->update(['status' => 'selesai']);
            }

            DB::commit();

            return back()->with('success', 'Pembayaran piutang berhasil dicatat.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error in PenjualanController@bayarPiutang: ' . $e->getMessage());
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}