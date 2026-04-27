<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'pelanggan_id',
        'user_id',
        'tanggal',
        'jenis_pembayaran',
        'jatuh_tempo',
        'total',
        'diskon',
        'pajak',
        'grand_total',
        'uang_dibayar',
        'kembalian',
        'status',
        'catatan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'total' => 'decimal:2',
        'diskon' => 'decimal:2',
        'pajak' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'uang_dibayar' => 'decimal:2',
        'kembalian' => 'decimal:2'
    ];

    // Relasi
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function details()
    {
        return $this->hasMany(PenjualanDetail::class);
    }

    // Scope untuk hari ini
    public function scopeHariIni($query)
    {
        return $query->whereDate('tanggal', today())
                    ->where('status', 'selesai');
    }

    // Scope untuk bulan ini
    public function scopeBulanIni($query)
    {
        return $query->whereMonth('tanggal', now()->month)
                    ->whereYear('tanggal', now()->year)
                    ->where('status', 'selesai');
    }

    // Accessor untuk sisa pembayaran
    public function getSisaPembayaranAttribute()
    {
        return $this->grand_total - $this->uang_dibayar;
    }

    // Accessor untuk status label
    public function getStatusLabelAttribute()
    {
        $labels = [
            'draft' => 'secondary',
            'selesai' => 'success',
            'batal' => 'danger',
            'piutang' => 'warning'
        ];
        
        return $labels[$this->status] ?? 'secondary';
    }
}