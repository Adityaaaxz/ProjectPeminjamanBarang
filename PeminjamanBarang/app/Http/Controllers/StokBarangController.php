<?php

namespace App\Http\Controllers;

use App\Models\StokBarang;
use Illuminate\Http\Request;

class StokBarangController extends Controller
{
    public function index()
    {
        $stok = StokBarang::latest()->get();
        return view('stok_barang', compact('stok'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string',
            'type_barang' => 'required|string',
            'stok'        => 'required|integer|min:0',
            'foto'        => 'nullable|image'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('stok', 'public');
        }

        StokBarang::create([
            'nama_barang' => $request->nama_barang,
            'type_barang' => $request->type_barang,
            'stok'        => $request->stok,
            'foto'        => $fotoPath,
        ]);

        return redirect()->back()->with('success', 'Barang berhasil ditambahkan');
    }
    
    public function destroy(StokBarang $stok)
    {
        $stok->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus');
    }
}
