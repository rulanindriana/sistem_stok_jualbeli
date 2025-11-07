@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Tambah Stok untuk {{ $product->nama }}</h2>

    <form action="{{ route('admin.products.stock.store', $product->id) }}" method="POST">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-medium">Jumlah</label>
            <input type="number" name="jumlah" class="w-full border border-gray-300 rounded px-3 py-2" required min="1">
        </div>

        <div class="mb-4">
            <label class="block mb-1 font-medium">Keterangan (opsional)</label>
            <textarea name="keterangan" rows="3" class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('products.index') }}" class="px-4 py-2 border rounded mr-2 text-gray-600">Batal</a>
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
