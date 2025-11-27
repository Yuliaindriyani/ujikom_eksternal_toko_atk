<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    protected $fillable = [
        'photo',
        'nama_produk',
        'stok',
        'harga'
    ];

    // Relasi ke penjualan (jika satu produk bisa dijual di banyak penjualan)
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'id_produk');
    }
}
