@extends('layouts.admin')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Tambah Produk</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium">Nama Produk</label>
            <input type="text" name="nama" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Supplier</label>
            <select name="supplier_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}">{{ $supplier->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Satuan (opsional)</label>
            <input type="text" name="satuan" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium">Deskripsi (opsional)</label>
            <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded px-3 py-2"></textarea>
        </div>

        <div class="flex justify-end">
            <a href="{{ route('products.index') }}" class="px-4 py-2 text-gray-600 border border-gray-300 rounded mr-2">Batal</a>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Simpan</button>
        </div>
    </form>
</div>
@endsection