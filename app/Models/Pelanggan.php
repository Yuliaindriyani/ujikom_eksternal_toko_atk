<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans'; // nama tabel
    protected $fillable = [
    'nama_pelanggan',
    'no_telp',
    'alamat',
    ];


    // Relasi ke Penjualan
    public function penjualans()
    {
        return $this->hasMany(Penjualan::class);
    }
}
