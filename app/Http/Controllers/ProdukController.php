<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with('kategori')
            ->orderBy('nama_produk')
            ->get();

        return view('produk.index', compact('produks'));
    }

    public function create()
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_produk' => 'required|unique:produks,kode_produk',
            'nama_produk' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $gambarPath;
        }

        $data['aktif'] = $request->has('aktif');

        Produk::create($data);

        // Redirect berdasarkan pilihan user
        $redirectTo = $request->input('redirect_to', 'index');

        if ($redirectTo === 'kasir') {
            // Redirect ke halaman kasir dengan produk baru
            return redirect()->route('penjualan.create')
                ->with('success', 'Produk berhasil ditambahkan dan siap dijual!');
        } elseif ($redirectTo === 'create') {
            return redirect()->route('produk.create')
                ->with('success', 'Produk berhasil ditambahkan. Silakan tambah produk baru.');
        }

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Produk $produk)
    {
        return view('produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        return view('produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_produk' => 'required|unique:produks,kode_produk,' . $produk->id,
            'nama_produk' => 'required|string|max:255',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string|max:20',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            $gambarPath = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $gambarPath;
        }

        $data['aktif'] = $request->has('aktif');

        $produk->update($data);

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        // Hapus gambar jika ada
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    // API untuk autocomplete (digunakan di kasir)
    public function search(Request $request)
    {
        $query = $request->get('q');

        $produks = Produk::where('aktif', true)
            ->where('stok', '>', 0)
            ->where(function ($q) use ($query) {
                $q->where('nama_produk', 'like', "%{$query}%")
                    ->orWhere('kode_produk', 'like', "%{$query}%");
            })
            ->select('id', 'kode_produk', 'nama_produk', 'harga_jual', 'stok', 'satuan')
            ->limit(10)
            ->get();

        return response()->json($produks);
    }

    // Quick store untuk modal di penjualan
    public function quickStore(Request $request)
    {
        try {
            $request->validate([
                'kode_produk' => 'required|unique:produks,kode_produk',
                'nama_produk' => 'required',
                'kategori_id' => 'required|exists:kategoris,id',
                'harga_jual' => 'required|numeric|min:0',
                'stok' => 'required|numeric|min:0',
                'satuan' => 'required|in:kg,buah,ikat,pack,box',
                'harga_beli' => 'nullable|numeric|min:0',
                'deskripsi' => 'nullable'
            ]);

            $produk = Produk::create([
                'kode_produk' => $request->kode_produk,
                'nama_produk' => $request->nama_produk,
                'kategori_id' => $request->kategori_id,
                'harga_beli' => $request->harga_beli ?? 0,
                'harga_jual' => $request->harga_jual,
                'stok' => $request->stok,
                'stok_minimum' => 10,
                'satuan' => $request->satuan,
                'deskripsi' => $request->deskripsi,
                'aktif' => true
            ]);

            return response()->json([
                'success' => true,
                'product' => [
                    'id' => $produk->id,
                    'kode_produk' => $produk->kode_produk,
                    'nama_produk' => $produk->nama_produk,
                    'kategori_nama' => $produk->kategori->nama_kategori,
                    'harga_jual' => $produk->harga_jual,
                    'stok' => $produk->stok,
                    'satuan' => $produk->satuan
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    // Get latest products for AJAX refresh
    public function getLatest()
    {
        $produks = Produk::with('kategori')
            ->where('aktif', true)
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('kategori.nama_kategori');

        return response()->json([
            'success' => true,
            'products' => $produks
        ]);
    }
}