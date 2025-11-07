@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Laporan Transaksi</h1>
    <p class="text-sm text-gray-500">Filter dan lihat laporan transaksi titip jual & retur berdasarkan tanggal, pengirim, dan toko.</p>
</div>

<div class="bg-white p-6 rounded-xl shadow">
    {{-- Filter --}}
    <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div>
            <label class="text-sm font-semibold">Pengirim</label>
            <select name="user_id" class="w-full border px-3 py-2 rounded-md">
                <option value="">Semua Pengirim</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold">Toko Mitra</label>
            <select name="mitra_store_id" class="w-full border px-3 py-2 rounded-md">
                <option value="">Semua Toko</option>
                @foreach($mitraStores as $store)
                    <option value="{{ $store->id }}" {{ request('mitra_store_id') == $store->id ? 'selected' : '' }}>{{ $store->nama }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-semibold">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="w-full border px-3 py-2 rounded-md">
        </div>
        <div>
            <label class="text-sm font-semibold">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="w-full border px-3 py-2 rounded-md">
        </div>
        <div class="md:col-span-4 flex justify-end gap-2 mt-2">
            <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-semibold">
                Cetak PDF
            </a>
            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-md font-semibold">
                Terapkan Filter
            </button>
        </div>
    </form>

    {{-- Titip Jual --}}
    <div class="mb-8">
        <h2 class="text-lg font-bold text-gray-700 mb-2">Transaksi Titip Jual</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 font-semibold">
                    <tr>
                        <th class="px-4 py-2">Tanggal</th>
                        <th class="px-4 py-2">Pengirim</th>
                        <th class="px-4 py-2">Toko</th>
                        <th class="px-4 py-2">Jumlah Produk</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($transaksis as $trx)
                        <tr>
                            <td class="px-4 py-2">{{ $trx->tanggal->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-2">{{ $trx->user->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $trx->mitraStore->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $trx->details->count() }} produk</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center text-gray-500">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Retur --}}
    <div>
        <h2 class="text-lg font-bold text-gray-700 mb-2">Transaksi Retur</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-100 font-semibold">
                    <tr>
                        <th class="px-4 py-2">Tanggal</th>
                        <th class="px-4 py-2">Pengirim</th>
                        <th class="px-4 py-2">Toko</th>
                        <th class="px-4 py-2">Produk</th>
                        <th class="px-4 py-2">Jumlah</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($returs as $r)
                        <tr>
                            <td class="px-4 py-2">{{ $r->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-4 py-2">{{ $r->user->name ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $r->mitraStore->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $r->product->nama ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $r->jumlah }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-2 text-center text-gray-500">Tidak ada data.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
