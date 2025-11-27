<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Produk;
use App\Models\Pelanggan;
use App\Models\Kasir;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung total penjualan hari ini
        $totalPenjualanHariIni = Penjualan::whereDate('tgl', now())
            ->get()
            ->sum(function ($p) {
                return ($p->harga * $p->jumlah) - ($p->harga * $p->jumlah * ($p->diskon / 100));
            });

        // Hitung total pendapatan keseluruhan
        $pendapatanTotal = Penjualan::all()
            ->sum(function ($p) {
                return ($p->harga * $p->jumlah) - ($p->harga * $p->jumlah * ($p->diskon / 100));
            });

        // Jumlah transaksi hari ini
        $jumlahTransaksiHariIni = Penjualan::whereDate('tgl', now())->count();

        // Jumlah produk terjual hari ini
        $produkTerjualHariIni = Penjualan::whereDate('tgl', now())->sum('jumlah');

        // History penjualan terbaru
        $historyPenjualan = Penjualan::with(['pelanggan', 'produk', 'kasir'])
                            ->latest()
                            ->take(10)
                            ->get();

        return view('home.dashboard', compact(
            'totalPenjualanHariIni',
            'pendapatanTotal',
            'jumlahTransaksiHariIni',
            'produkTerjualHariIni',
            'historyPenjualan'
        ));
    }
}
