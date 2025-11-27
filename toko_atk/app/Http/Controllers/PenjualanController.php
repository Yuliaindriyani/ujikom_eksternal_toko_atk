<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pelanggan;
use App\Models\Produk;
use App\Models\Kasir;

class PenjualanController extends Controller
{
    public function index()
    {
        $penjualan = Penjualan::with(['pelanggan', 'kasir', 'produk'])->latest()->paginate(10);
        return view('home.penjualan.index', compact('penjualan'));
    }

    public function create()
    {
        $pelanggan = Pelanggan::all();
        $produk = Produk::all();
        $kasir = Kasir::all();

        $autoNota = $this->generateNoNota('BDG');

        return view('home.penjualan.create', compact('pelanggan', 'produk', 'kasir', 'autoNota'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pelanggan' => 'nullable|exists:pelanggans,id',
            'tgl' => 'required|date',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0|max:99',
            'bayar' => 'required|numeric|min:0',
            'id_kasir' => 'required|exists:kasirs,id',
        ]);

        $produk = Produk::findOrFail($validated['id_produk']);
        $harga = $produk->harga;

        $diskon = $validated['diskon'] ?? 0;
        if ($diskon > 99) $diskon = 99;

        $total = ($harga * $validated['jumlah']) * (1 - $diskon / 100);
        $kembalian = max($validated['bayar'] - $total, 0);
        $status = $validated['bayar'] >= $total ? 'Lunas' : 'Belum Lunas';

        // Gunakan nomor nota yang sudah dibuat di create
        $noNota = $this->generateNoNota('BDG');

        Penjualan::create([
            'no_nota' => $noNota,
            'kota' => 'BDG',
            'id_pelanggan' => $validated['id_pelanggan'],
            'tgl' => $validated['tgl'],
            'id_produk' => $validated['id_produk'],
            'jumlah' => $validated['jumlah'],
            'harga' => $harga,
            'diskon' => $diskon,
            'total' => $total, // pastikan migration fieldnya total
            'bayar' => $validated['bayar'],
            'kembalian' => $kembalian,
            'status' => $status,
            'id_kasir' => $validated['id_kasir'],
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $pelanggan = Pelanggan::all();
        $produk = Produk::all();
        $kasir = Kasir::all();

        return view('home.penjualan.edit', compact('penjualan', 'pelanggan', 'produk', 'kasir'));
    }

    public function update(Request $request, $id)
    {
        $penjualan = Penjualan::findOrFail($id);

        $validated = $request->validate([
            'id_pelanggan' => 'nullable|exists:pelanggans,id',
            'tgl' => 'required|date',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'diskon' => 'nullable|numeric|min:0|max:99',
            'bayar' => 'required|numeric|min:0',
            'id_kasir' => 'required|exists:kasirs,id',
        ]);

        $produk = Produk::findOrFail($validated['id_produk']);
        $harga = $produk->harga;
        $diskon = $validated['diskon'] ?? 0;
        if ($diskon > 99) $diskon = 99;

        $total = ($harga * $validated['jumlah']) * (1 - $diskon / 100);
        $kembalian = max($validated['bayar'] - $total, 0);
        $status = $validated['bayar'] >= $total ? 'Lunas' : 'Belum Lunas';

        $penjualan->update([
            'id_pelanggan' => $validated['id_pelanggan'],
            'tgl' => $validated['tgl'],
            'id_produk' => $validated['id_produk'],
            'jumlah' => $validated['jumlah'],
            'harga' => $harga,
            'diskon' => $diskon,
            'total' => $total,
            'bayar' => $validated['bayar'],
            'kembalian' => $kembalian,
            'status' => $status,
            'id_kasir' => $validated['id_kasir'],
        ]);

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $penjualan->delete();

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dihapus!');
    }

    private function generateNoNota($kota)
    {
        $today = date('Ymd');
        $prefix = $kota . '-' . $today;

        $last = Penjualan::where('no_nota', 'LIKE', $prefix . '%')
            ->orderBy('id', 'DESC')
            ->first();

        $lastNumber = $last ? intval(substr($last->no_nota, -4)) + 1 : 1;

        return $prefix . '-' . str_pad($lastNumber, 4, '0', STR_PAD_LEFT);
    }
}
