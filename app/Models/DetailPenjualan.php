<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPenjualan extends Model
{
    use HasFactory;

    protected $table = 'detail_penjualans';

    // Kolom yang dapat diisi (fillable)
    protected $fillable = [
        'id_penjualan',
        'id_produk',
        'jumlah',
        'harga',
        'subtotal',
    ];

    // Relasi ke model Penjualan
    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'id_penjualan');
    }

    // Relasi ke model Produk
    public function produk()
    {
        return $this->belongsTo(Produk::class, 'id_produk');
    }
}
