<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_nota',
        'kota',
        'id_pelanggan',
        'id_kasir',
        'tgl',
        'id_produk',
        'jumlah',
        'harga',
        'diskon',
        'bayar',
        'kembalian',
        'status'
    ];

    // Cast untuk field tertentu
    protected $casts = [
        'tgl' => 'date', // agar bisa langsung pakai ->format() di Blade
    ];
    
    // Relasi ke pelanggan
    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan');
    }

    // Relasi ke kasir
    public function kasir()
    {
        return $this->belongsTo(Kasir::class, 'id_kasir');
    }

    // Relasi ke produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
