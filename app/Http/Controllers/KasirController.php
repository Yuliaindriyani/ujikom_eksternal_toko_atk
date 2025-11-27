<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;
use Illuminate\Support\Facades\Hash;

class KasirController extends Controller
{
    // Menampilkan semua kasir
    public function index()
    {
        $kasir = Kasir::all();
        return view('home.kasir.index', compact('kasir'));
    }

    // Form tambah kasir
    public function create()
    {
        return view('home.kasir.create');
    }

    // Simpan kasir baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:kasirs,email',
            'password' => 'required|min:6|confirmed',
        ]);

        Kasir::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil ditambahkan!');
    }

    // Form edit kasir
    public function edit(string $id)
    {
        $kasir = Kasir::findOrFail($id);
        return view('home.kasir.edit', compact('kasir'));
    }

    // Update data kasir
    public function update(Request $request, string $id)
    {
        $kasir = Kasir::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:kasirs,email,' . $kasir->id,
            'password' => 'nullable|min:6|confirmed',
        ]);

        $kasir->name = $validated['name'];
        $kasir->email = $validated['email'];
        if (!empty($validated['password'])) {
            $kasir->password = Hash::make($validated['password']);
        }
        $kasir->save();

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil diperbarui!');
    }

    // Hapus kasir
    public function destroy(string $id)
    {
        $kasir = Kasir::findOrFail($id);
        $kasir->delete();

        return redirect()->route('kasir.index')->with('success', 'Kasir berhasil dihapus!');
    }
}
