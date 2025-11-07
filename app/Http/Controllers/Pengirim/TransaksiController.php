<?php

namespace App\Http\Controllers\Pengirim;

use App\Http\Controllers\Controller;
use App\Models\MitraStore;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;


class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['mitraStore', 'details'])
            ->where('user_id', Auth::id());

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal_mulai')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_mulai);
        }
        if ($request->filled('tanggal_selesai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_selesai);
        }

        // Filter berdasarkan toko mitra
        if ($request->filled('mitra_store_id')) {
            $query->where('mitra_store_id', $request->mitra_store_id);
        }

        $transaksis = $query->latest()->paginate(10);
        $mitraStores = \App\Models\MitraStore::all();

        return view('pengirim.transaksi.index', compact('transaksis', 'mitraStores'));
    }

    public function create()
    {
        $mitra_store = MitraStore::all(); // ubah dari $tokoMitra menjadi $mitra_store
        $products = Product::all();
        return view('pengirim.transaksi.create', compact('mitra_store', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mitra_store_id' => 'required|exists:mitra_stores,id',
            'produk_id.*' => 'required|exists:products,id',
            'jumlah.*' => 'required|integer|min:1',
        ]);


        // Simpan transaksi utama
        $transaksi = Transaction::create([
            'user_id' => Auth::id(),
            'mitra_store_id' => $request->mitra_store_id,
            'tanggal' => now(),
        ]);

        // Simpan detail transaksi
        foreach ($request->produk_id as $index => $idProduk) {
            $jumlah = $request->jumlah[$index];
            $produk = Product::find($idProduk);
            $produk->stok -= $jumlah;
            $produk->save();

            TransactionDetail::create([
                'transaction_id' => $transaksi->id,
                'product_id' => $idProduk,
                'jumlah' => $jumlah,
            ]);
        }

        return redirect()->route('pengirim.transaksi.index')->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show($id)
    {
        $transaksi = Transaction::with(['mitraStore', 'details.product'])->where('user_id', Auth::id())->findOrFail($id);
        return view('pengirim.transaksi.show', compact('transaksi'));
    }

        public function downloadPdf($id)
    {
        $transaksi = Transaction::with(['mitraStore', 'details.product', 'user'])
            ->where('user_id', Auth::id()) // hanya boleh akses miliknya sendiri
            ->findOrFail($id);

        $pdf = Pdf::loadView('pengirim.transaksi.pdf', compact('transaksi'))->setPaper('a6');

        return $pdf->download('struk-transaksi-TX-' . str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) . '.pdf');
    }

}
