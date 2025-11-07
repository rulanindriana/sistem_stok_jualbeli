<?php

namespace App\Http\Controllers\Pengirim;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MitraStore;
use App\Models\Product;
use App\Models\Retur;
use Illuminate\Support\Facades\Auth;

class ReturController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Retur::with(['product', 'mitraStore'])
            ->where('user_id', Auth::id());

        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('created_at', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('created_at', '<=', $request->tanggal_selesai);
        }
        if ($request->filled('mitra_store_id')) {
            $query->where('mitra_store_id', $request->mitra_store_id);
        }

        $returs = $query->latest()->paginate(10);
        $mitraStores = MitraStore::all();

        return view('pengirim.retur.index', compact('returs', 'mitraStores'));
    }

    public function create()
    {
        $products = Product::all();
        $mitraStores = MitraStore::all();
        return view('pengirim.retur.create', compact('products', 'mitraStores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mitra_store_id' => 'required|exists:mitra_stores,id',
            'produk_id' => 'required|array',
            'produk_id.*' => 'exists:products,id',
            'jumlah' => 'required|array',
            'jumlah.*' => 'integer|min:1',
            'catatan' => 'nullable|string',
            'bukti_foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto jika ada
        $path = null;
        if ($request->hasFile('bukti_foto')) {
            $path = $request->file('bukti_foto')->store('retur_bukti', 'public');
        }

        // Simpan retur per produk
        foreach ($request->produk_id as $i => $produkId) {
            Retur::create([
                'user_id' => Auth::id(),
                'product_id' => $produkId,
                'mitra_store_id' => $request->mitra_store_id,
                'jumlah' => $request->jumlah[$i],
                'catatan' => $request->catatan,
                'bukti_foto' => $path,
            ]);
        }

        return redirect()->route('pengirim.retur.index')->with('success', 'Retur berhasil dikirim.');
    }


}
