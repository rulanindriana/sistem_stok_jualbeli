<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MitraStore;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MitraStoreController extends Controller
{
    public function index()
    {
        $mitraStores = MitraStore::latest()->get();
        return view('admin.mitra.index', compact('mitraStores'));
    }

    public function create()
    {
        return view('admin.mitra.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'maps_url' => 'nullable|url',
        ]);

        MitraStore::create([
            'kode' => strtoupper(Str::random(6)),
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'maps_url' => $request->maps_url,
        ]);

        return redirect()->route('mitra.index')->with('success', 'Toko mitra berhasil ditambahkan.');
    }

    public function edit(MitraStore $mitra)
    {
        return view('admin.mitra.edit', compact('mitra'));
    }

    public function update(Request $request, MitraStore $mitra)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'maps_url' => 'nullable|url',
        ]);

        $mitra->update([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'maps_url' => $request->maps_url,
        ]);

        return redirect()->route('mitra.index')->with('success', 'Toko mitra berhasil diperbarui.');
    }

    public function destroy(MitraStore $mitra)
    {
        $mitra->delete();
        return redirect()->route('mitra.index')->with('success', 'Toko mitra berhasil dihapus.');
    }
}
