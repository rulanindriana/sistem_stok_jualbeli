@extends('layouts.pengirim')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow-md border border-gray-200">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Transaksi Titip Barang</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 border border-green-300 rounded">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('pengirim.transaksi.store') }}">
        @csrf

        {{-- Pilih Toko --}}
        <div class="mb-5">
            <label for="mitra_store_id" class="block text-sm font-medium text-gray-700 mb-1">Pilih Toko Mitra</label>
            <select name="mitra_store_id" id="mitra_store_id" required
                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400">
                <option value="">-- Pilih Toko --</option>
                @foreach($mitra_store as $toko)
                    <option value="{{ $toko->id }}">{{ $toko->nama }} - {{ $toko->kode }}</option>
                @endforeach
            </select>
        </div>

        {{-- Kontainer Produk --}}
        <div id="produkContainer">
            <div class="mb-4 flex gap-4 items-center">
                <select name="produk_id[]" required
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $produk)
                        <option value="{{ $produk->id }}">{{ $produk->nama }} (Stok: {{ $produk->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="jumlah[]" min="1" placeholder="Jumlah" required
                    class="w-1/3 border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400">
                <button type="button" onclick="hapusProduk(this)"
                    class="text-red-500 hover:text-red-700 text-xl font-bold">&times;</button>
            </div>
        </div>

        {{-- Tombol Tambah Produk --}}
        <button type="button" onclick="tambahProduk()"
            class="mb-6 text-sm bg-gray-100 hover:bg-gray-200 text-gray-800 px-3 py-2 rounded shadow-sm">
            + Tambah Produk
        </button>

        {{-- Tombol Aksi --}}
        <div class="flex justify-between">
            <a href="{{ route('pengirim.transaksi.index') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 transition">Batal</a>

            <button type="submit"
                class="px-5 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
                Simpan Transaksi
            </button>
        </div>
    </form>
</div>

{{-- Script --}}
<script>
    function tambahProduk() {
        const container = document.getElementById('produkContainer');
        const html = `
            <div class="mb-4 flex gap-4 items-center">
                <select name="produk_id[]" required
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400">
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $produk)
                        <option value="{{ $produk->id }}">{{ $produk->nama }} (Stok: {{ $produk->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="jumlah[]" min="1" placeholder="Jumlah" required
                    class="w-1/3 border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400">
                <button type="button" onclick="hapusProduk(this)"
                    class="text-red-500 hover:text-red-700 text-xl font-bold">&times;</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }

    function hapusProduk(btn) {
        const row = btn.parentElement;
        row.remove();
    }
</script>
@endsection
