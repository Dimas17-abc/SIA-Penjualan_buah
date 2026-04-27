<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kategori',  // Field baru yang Anda punya
        'nama_kategori',
        'deskripsi',
        'aktif'  // Tambahkan ini
    ];

    protected $casts = [
        'aktif' => 'boolean'
    ];

    // Relasi ke produk
    public function produks()
    {
        return $this->hasMany(Produk::class);
    }
}