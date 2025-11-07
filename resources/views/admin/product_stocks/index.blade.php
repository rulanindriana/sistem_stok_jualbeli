@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">📦 Riwayat Stok Masuk</h2>
</div>

{{-- Filter Form --}}
<form method="GET" action="{{ route('riwayat.stok') }}" class="mb-6 bg-white p-4 rounded shadow flex flex-wrap items-end gap-6">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
        <div class="relative">
            <input type="date" name="from" value="{{ request('from') }}" 
                   class="w-48 border border-gray-300 rounded px-3 py-2 text-sm focus:ring-2 focus:ring-red-500 focus:outline-none">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
        <div class="relative">
            <input type="date" name="to" value="{{ request('to') }}" 
                   class="w-48 border border-gray-300 rounded px-3 py-2 text-sm focus:ring-2 focus:ring-red-500 focus:outline-none">
        </div>
    </div>

    <div class="mt-5">
        <button type="submit" 
                class="inline-flex items-center bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3M16 7V3M3 11h18M5 19h14a2 2 0 002-2V7H3v10a2 2 0 002 2z"/>
            </svg>
            Filter
        </button>
    </div>
</form>

{{-- Table --}}
<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full table-auto text-sm text-gray-700">
        <thead class="bg-gray-100">
            <tr class="text-left">
                <th class="px-4 py-3 font-semibold">Tanggal</th>
                <th class="px-4 py-3 font-semibold">Kode Produk</th>
                <th class="px-4 py-3 font-semibold">Nama Produk</th>
                <th class="px-4 py-3 font-semibold">Supplier</th>
                <th class="px-4 py-3 font-semibold">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($stocks as $stock)
            <tr class="border-t hover:bg-gray-50">
                <td class="px-4 py-2">{{ $stock->created_at->format('d-m-Y H:i') }}</td>
                <td class="px-4 py-2 font-mono text-red-700">{{ $stock->product->kode }}</td>
                <td class="px-4 py-2">{{ $stock->product->nama }}</td>
                <td class="px-4 py-2">{{ $stock->product->supplier->nama }}</td>
                <td class="px-4 py-2 font-semibold text-green-700">{{ $stock->jumlah }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4 text-gray-500 italic">Tidak ada data stok untuk rentang tanggal tersebut.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
