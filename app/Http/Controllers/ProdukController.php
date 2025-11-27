<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produk = Produk::all();
        return view('home.produk.index', compact('produk'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('home.produk.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validasi
    $validated = $request->validate([
        'nama_produk' => 'required|max:255',
        'harga' => 'required|numeric|min:0',
        'stok' => 'required|integer|min:0',
        'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
    ]);
    // Ambil Produk
    $produk = Produk::find($request->id_produk);

    // Cek stok kucup atau tidak
    if ($request)

    // Simpan file photo
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $fileName = 'photo-' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('image'), $fileName);
    } else {
        $fileName = 'nophoto.jpg';
    }

    // Simpan ke database
    Produk::create(array_merge($validated, ['photo' => $fileName]));

    return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan!');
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
        $produk = Produk::findOrFail($id);
        return view('home.produk.edit', compact('produk'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'photo' => 'nullable|image|mimes:jpg,png,jpeg|max:4096',
            'nama_produk' => 'required|max:255',
            'stok' => 'required|integer|min:0',
            'harga' => 'required|numeric|min:0',
        ]);

        if ($request->hasFile('photo')) {
            if ($produk->photo && $produk->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $produk->photo))) {
                unlink(public_path('image/' . $produk->photo));
            }
            $fileName = 'photo-' . uniqid() . '.' . $request->photo->extension();
            $request->photo->move(public_path('image'), $fileName);
        } else {
            $fileName = $produk->photo;
        }

        $produk->update(array_merge($validated, ['photo' => $fileName]));

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        if ($produk->photo && $produk->photo != 'nophoto.jpg' && file_exists(public_path('image/' . $produk->photo))) {
            unlink(public_path('image/' . $produk->photo));
        }
        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
