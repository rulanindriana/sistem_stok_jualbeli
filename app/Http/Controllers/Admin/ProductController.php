<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductStock;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('supplier')->get();
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $suppliers = Supplier::all();
        return view('admin.products.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
            'satuan' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        // Generate kode dari nama supplier + random
        $supplier = Supplier::find($request->supplier_id);
        $kodeAwal = strtoupper(Str::slug(Str::substr($supplier->nama, 0, 3), ''));
        $kode = $kodeAwal . strtoupper(Str::random(3));

        Product::create([
            'nama' => $request->nama,
            'kode' => $kode,
            'supplier_id' => $request->supplier_id,
            'stok' => 0,
            'satuan' => $request->satuan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        $suppliers = Supplier::all();
        return view('admin.products.edit', compact('product', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'supplier_id' => 'required|exists:suppliers,id',
            'satuan' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
        ]);

        $product->update([
            'nama' => $request->nama,
            'supplier_id' => $request->supplier_id,
            'satuan' => $request->satuan,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function stock($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.products.stock', compact('product'));
    }

    public function storeStock(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string'
        ]);

        $product = Product::findOrFail($id);

        // Tambahkan stok ke produk
        $product->stok += $request->jumlah;
        $product->save();

        // Simpan riwayat stok
        ProductStock::create([
            'product_id' => $product->id,
            'jumlah' => $request->jumlah,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('products.index')->with('success', 'Stok berhasil ditambahkan.');
    }
}
