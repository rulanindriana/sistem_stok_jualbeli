@extends('layouts.pengirim')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Form Retur Produk</h2>

    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
            <ul class="text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('pengirim.retur.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Toko Mitra --}}
        <div class="mb-4">
            <label for="mitra_store_id" class="block mb-1 font-medium">Toko Mitra</label>
            <select name="mitra_store_id" id="mitra_store_id" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Pilih Toko --</option>
                @foreach($mitraStores as $store)
                    <option value="{{ $store->id }}">{{ $store->nama }} - {{ $store->kode }}</option>
                @endforeach
            </select>
        </div>

        {{-- Produk Retur Dinamis --}}
        <div id="produkContainer">
            <div class="mb-4 flex gap-4">
                <select name="produk_id[]" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->nama }} (Stok: {{ $product->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="jumlah[]" class="w-1/3 border rounded px-3 py-2" placeholder="Jumlah" min="1" required>
                <button type="button" class="text-red-600 text-sm" onclick="this.parentElement.remove()">Hapus</button>
            </div>
        </div>

        <button type="button" onclick="tambahProduk()" class="mb-4 px-3 py-1 bg-gray-200 rounded hover:bg-gray-300 text-sm">
            + Tambah Produk
        </button>

        {{-- Catatan --}}
        <div class="mb-4">
            <label for="catatan" class="block mb-1 font-medium">Catatan (opsional)</label>
            <textarea name="catatan" id="catatan" rows="3" class="w-full border rounded px-3 py-2" placeholder="Contoh: Produk expired, kemasan rusak, dll."></textarea>
        </div>

        {{-- Foto Bukti --}}
        <div class="mb-4">
            <label for="bukti_foto" class="block mb-1 font-medium">Upload Bukti Foto (opsional)</label>
            <input type="file" name="bukti_foto" id="bukti_foto" accept="image/*" class="w-full border rounded px-3 py-2">
            <small class="text-gray-500 text-sm">Format: JPG/PNG, maks. 2MB</small>
        </div>

        <div class="flex justify-between items-center mt-6">
            <a href="{{ route('pengirim.retur.index') }}" class="text-sm text-gray-600 hover:text-red-600">
                &larr; Batal & Kembali
            </a>
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Kirim Retur
            </button>
        </div>
    </form>
</div>

<script>
    function tambahProduk() {
        const container = document.getElementById('produkContainer');
        const html = `
            <div class="mb-4 flex gap-4">
                <select name="produk_id[]" class="w-full border rounded px-3 py-2" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}">{{ $product->nama }} (Stok: {{ $product->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="jumlah[]" class="w-1/3 border rounded px-3 py-2" placeholder="Jumlah" min="1" required>
                <button type="button" class="text-red-600 text-sm" onclick="this.parentElement.remove()">Hapus</button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
    }
</script>
@endsection
