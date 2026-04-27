<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_pelanggan',
        'nama_pelanggan',
        'email',
        'telepon',
        'alamat',
        'tipe',
        'saldo_piutang',
        'batas_kredit'
    ];

    protected $casts = [
        'saldo_piutang' => 'decimal:2'
    ];

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }

    // Jika ingin eager load count
    public static function boot()
    {
        parent::boot();

        static::addGlobalScope('withCounts', function ($builder) {
            $builder->withCount('penjualans');
        });
    }
}