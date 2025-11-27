<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DetailPenjualan;
use App\Models\Produk;
use App\Models\Penjualan;

class DetailPenjualanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $detail_penjualan = DetailPenjualan::with(['produk', 'penjualan'])->get();
        return view('home.detail_penjualan.index', compact('detail_penjualan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $produk = Produk::all();
        $penjualan = Penjualan::all();
        return view('home.detail_penjualan.create', compact('produk', 'penjualan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_penjualan' => 'required|exists:penjualans,id',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        // Hitung subtotal
        $subtotal = $validated['harga'] * $validated['jumlah'];

        DetailPenjualan::create([
            'id_penjualan' => $validated['id_penjualan'],
            'id_produk' => $validated['id_produk'],
            'jumlah' => $validated['jumlah'],
            'harga' => $validated['harga'],
            'subtotal' => $subtotal,
        ]);

    return redirect()->route('detail_penjualan.index')
        ->with('success', 'Detail penjualan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $detail_penjualan = DetailPenjualan::findOrFail($id);
        $produk = Produk::all();
        $penjualan = Penjualan::all();

        return view('home.detail_penjualan.edit', compact('detail_penjualan', 'produk', 'penjualan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $detail_penjualan = DetailPenjualan::findOrFail($id);

        $validated = $request->validate([
            'id_penjualan' => 'required|exists:penjualans,id',
            'id_produk' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'harga' => 'required|numeric|min:0',
        ]);

        // Hitung subtotal baru
        $subtotal = $validated['harga'] * $validated['jumlah'];

        $detail_penjualan->update([
            'id_penjualan' => $validated['id_penjualan'],
            'id_produk' => $validated['id_produk'],
            'jumlah' => $validated['jumlah'],
            'harga' => $validated['harga'],
            'subtotal' => $subtotal,
        ]);

    return redirect()->route('detail_penjualan.index')
        ->with('success', 'Detail penjualan berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $detail_penjualan = DetailPenjualan::findOrFail($id);
        $detail_penjualan->delete();

    return redirect()->route('detail_penjualan.index')
        ->with('success', 'Detail penjualan berhasil dihapus!');
    }
}
