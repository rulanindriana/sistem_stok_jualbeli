@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Data Produk</h2>
    <a href="{{ route('products.create') }}" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
        + Tambah Produk
    </a>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-300 text-green-800 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full table-auto text-sm">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-3 text-left font-semibold">Kode</th>
                <th class="px-4 py-3 text-left font-semibold">Nama</th>
                <th class="px-4 py-3 text-left font-semibold">Supplier</th>
                <th class="px-4 py-3 text-left font-semibold">Stok</th>
                <th class="px-4 py-3 text-left font-semibold">Satuan</th>
                <th class="px-4 py-3 text-center font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($products as $product)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-2 font-mono">{{ $product->kode }}</td>
                <td class="px-4 py-2">{{ $product->nama }}</td>
                <td class="px-4 py-2">{{ $product->supplier->nama }}</td>
                <td class="px-4 py-2">{{ $product->stok }}</td>
                <td class="px-4 py-2">{{ $product->satuan }}</td>
                <td class="px-4 py-2 text-center">
                    <div class="flex items-center justify-center gap-3">

                        {{-- Edit Icon --}}
                        <a href="{{ route('products.edit', $product->id) }}"
                            class="text-blue-600 hover:text-blue-800" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536M9 13l6.586-6.586a2 2 0 112.828 2.828L11.828 15.828a4 4 0 01-1.414.828l-4 1a1 1 0 01-1.263-1.263l1-4a4 4 0 01.828-1.414L15.232 5.232z" />
                            </svg>
                        </a>

                        {{-- Delete Icon --}}
                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </form>

                        {{-- Tambah Stok Icon --}}
                        <a href="{{ route('admin.products.stock', $product->id) }}"
                            class="text-green-600 hover:text-green-800" title="Tambah Stok"> Tambah Stok
                        </a>

                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
