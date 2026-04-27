<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'kategori_id',
        'kode_produk',
        'nama_produk',
        'harga_beli',
        'harga_jual',
        'stok',
        'stok_minimum',
        'satuan',
        'deskripsi',
        'gambar',
        'aktif'
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'aktif' => 'boolean'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class)->withDefault([
            'nama_kategori' => 'Tanpa Kategori'
        ]);
    }

    public function penjualanDetails()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    // Accessor untuk status stok
    public function getStokStatusAttribute()
    {
        if ($this->stok == 0) {
            return 'danger'; // Habis
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'warning'; // Minimum
        }
        return 'success'; // Aman
    }

    // Accessor untuk label stok
    public function getStokLabelAttribute()
    {
        if ($this->stok == 0) {
            return 'Habis';
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'Minimum';
        }
        return 'Tersedia';
    }

    // Accessor untuk keuntungan
    public function getKeuntunganAttribute()
    {
        return $this->harga_jual - $this->harga_beli;
    }

    // Scope untuk produk aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Scope untuk stok tersedia
    public function scopeStokTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }
}