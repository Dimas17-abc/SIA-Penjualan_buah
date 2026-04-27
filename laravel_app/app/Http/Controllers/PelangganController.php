<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::orderBy('nama_pelanggan');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('telepon', 'like', "%{$search}%");
            });
        }

        $pelanggans = $query->paginate(20);

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_pelanggan' => 'required|unique:pelanggans,kode_pelanggan',
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'nullable|email|unique:pelanggans,email',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'tipe' => 'required|in:retail,grosir,reseller',
            'batas_kredit' => 'nullable|numeric|min:0',
        ]);

        Pelanggan::create([
            'kode_pelanggan' => $request->kode_pelanggan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tipe' => $request->tipe,
            'saldo_piutang' => 0,
            'batas_kredit' => $request->batas_kredit,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Pelanggan $pelanggan)
    {
        $pelanggan->load(['penjualan' => function($query) {
            $query->where('status', 'piutang')
                  ->orderBy('tanggal', 'desc');
        }]);
        
        return view('pelanggan.show', compact('pelanggan'));
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $request->validate([
            'kode_pelanggan' => 'required|unique:pelanggans,kode_pelanggan,' . $pelanggan->id,
            'nama_pelanggan' => 'required|string|max:255',
            'email' => 'nullable|email|unique:pelanggans,email,' . $pelanggan->id,
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'tipe' => 'required|in:retail,grosir,reseller',
            'batas_kredit' => 'nullable|numeric|min:0',
        ]);

        $pelanggan->update([
            'kode_pelanggan' => $request->kode_pelanggan,
            'nama_pelanggan' => $request->nama_pelanggan,
            'email' => $request->email,
            'telepon' => $request->telepon,
            'alamat' => $request->alamat,
            'tipe' => $request->tipe,
            'batas_kredit' => $request->batas_kredit,
        ]);

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        // Cek apakah pelanggan masih memiliki transaksi
        if ($pelanggan->penjualan()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    // API untuk autocomplete (digunakan di kasir)
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        $pelanggans = Pelanggan::where(function($q) use ($query) {
                $q->where('nama_pelanggan', 'like', "%{$query}%")
                  ->orWhere('kode_pelanggan', 'like', "%{$query}%");
            })
            ->select('id', 'kode_pelanggan', 'nama_pelanggan', 'tipe')
            ->limit(10)
            ->get();
        
        return response()->json($pelanggans);
    }
}