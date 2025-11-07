@extends('layouts.pengirim')

@section('content')

{{-- Header --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-semibold text-gray-800">Riwayat Retur Produk</h1>
        <p class="text-sm text-gray-500">Kelola dan pantau pengembalian barang dari mitra toko</p>
    </div>
    <a href="{{ route('pengirim.retur.create') }}" class="inline-flex items-center bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700 shadow">
        + Retur Baru
    </a>
</div>

{{-- Box --}}
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Data Retur</h2>

    {{-- Filter --}}
    <form method="GET" action="{{ route('pengirim.retur.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
            <label for="tanggal_mulai" class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
            <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ request('tanggal_mulai') }}"
                class="mt-1 w-full border border-gray-300 rounded px-3 py-2 shadow-sm focus:ring focus:ring-red-200">
        </div>
        <div>
            <label for="tanggal_selesai" class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ request('tanggal_selesai') }}"
                class="mt-1 w-full border border-gray-300 rounded px-3 py-2 shadow-sm focus:ring focus:ring-red-200">
        </div>
        <div>
            <label for="mitra_store_id" class="block text-sm font-medium text-gray-700">Toko Mitra</label>
            <select name="mitra_store_id" id="mitra_store_id"
                class="mt-1 w-full border border-gray-300 rounded px-3 py-2 shadow-sm focus:ring focus:ring-red-200">
                <option value="">Semua</option>
                @foreach ($mitraStores as $store)
                    <option value="{{ $store->id }}" {{ request('mitra_store_id') == $store->id ? 'selected' : '' }}>
                        {{ $store->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-3 text-right">
            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 mt-2 shadow">
                Filter
            </button>
        </div>
    </form>

    {{-- Tabel --}}
    @if($returs->isEmpty())
        <div class="p-4 bg-yellow-100 text-yellow-800 rounded shadow-sm">
            Tidak ada data retur ditemukan.
        </div>
    @else
    <div x-data="{ modalOpen: false, selected: null }">
        <div class="overflow-x-auto rounded shadow">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-50 border-b font-semibold">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Toko Mitra</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($returs as $retur)
                    <tr>
                        <td class="px-4 py-2">{{ $retur->created_at->format('d-m-Y H:i') }}</td>
                        <td class="px-4 py-2">{{ $retur->mitraStore->nama }}</td>
                        <td class="px-4 py-2">{{ $retur->product->nama }}</td>
                        <td class="px-4 py-2">{{ $retur->jumlah }} {{ $retur->product->satuan }}</td>
                        <td class="px-4 py-2">
                            <button @click="selected = {{ $retur->id }}; modalOpen = true"
                                class="text-blue-600 hover:underline">Lihat Detail</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $returs->links() }}</div>

        {{-- Modal --}}
        <template x-if="modalOpen">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                    <button @click="modalOpen = false" class="absolute top-3 right-3 text-gray-500 text-2xl">&times;</button>

                    @foreach($returs as $retur)
                    <div x-show="selected === {{ $retur->id }}">
                        <h3 class="text-center font-bold text-lg mb-2">DETAIL RETUR</h3>
                        <hr class="mb-2">
                        <p><strong>Tanggal:</strong> {{ $retur->created_at->format('d-m-Y H:i') }}</p>
                        <p><strong>Toko:</strong> {{ $retur->mitraStore->nama }} ({{ $retur->mitraStore->kode }})</p>
                        <p><strong>Produk:</strong> {{ $retur->product->nama }} ({{ $retur->product->kode }})</p>
                        <p><strong>Jumlah:</strong> {{ $retur->jumlah }} {{ $retur->product->satuan }}</p>
                        <p><strong>Catatan:</strong> {{ $retur->catatan ?: '-' }}</p>

                        @if($retur->bukti_foto)
                        <div class="mt-4">
                            <p class="font-medium mb-1">Bukti Foto:</p>
                            <img src="{{ asset('storage/' . $retur->bukti_foto) }}" class="rounded border w-full" alt="Bukti Foto">
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </template>
    </div>
    @endif
</div>

@endsection
