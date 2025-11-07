@extends('layouts.admin')

@section('content')
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Data Transaksi</h1>
    <p class="text-sm text-gray-500">Daftar lengkap transaksi titip jual & retur produk.</p>
</div>

<div class="bg-white p-6 rounded-xl shadow" x-data="{ tab: 'titip', modalOpen: false, selected: null }">
    {{-- Filter --}}
    <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block text-sm font-semibold mb-1">Filter Toko Mitra</label>
            <select name="mitra_store_id" class="w-full border border-gray-300 px-3 py-2 rounded-md">
                <option value="">Semua Toko</option>
                @foreach($mitraStores as $store)
                    <option value="{{ $store->id }}" {{ request('mitra_store_id') == $store->id ? 'selected' : '' }}>
                        {{ $store->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-semibold mb-1">Filter Pengirim</label>
            <select name="user_id" class="w-full border border-gray-300 px-3 py-2 rounded-md">
                <option value="">Semua Pengirim</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-md font-semibold transition">
                Terapkan Filter
            </button>
        </div>
    </form>

    {{-- Tab Navigation --}}
    <div class="flex gap-4 border-b border-gray-200 mb-4">
        <button @click="tab = 'titip'" :class="tab === 'titip' ? 'text-red-600 border-b-2 border-red-600' : 'text-gray-500 hover:text-gray-700'" class="pb-2 font-medium">
            Titip Jual
        </button>
        <button @click="tab = 'retur'" :class="tab === 'retur' ? 'text-red-600 border-b-2 border-red-600' : 'text-gray-500 hover:text-gray-700'" class="pb-2 font-medium">
            Retur
        </button>
    </div>

    {{-- TITIP JUAL --}}
    <div x-show="tab === 'titip'" class="overflow-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Pengirim</th>
                    <th class="px-4 py-2">Toko</th>
                    <th class="px-4 py-2">Jumlah Produk</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($transaksis as $trx)
                <tr>
                    <td class="px-4 py-2">{{ $trx->tanggal->format('d-m-Y H:i') }}</td>
                    <td class="px-4 py-2">{{ $trx->user->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $trx->mitraStore->nama ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $trx->details->count() }} produk</td>
                    <td class="px-4 py-2">
                        <button @click="selected = {{ $trx->id }}; modalOpen = true" class="text-blue-600 hover:underline">
                            Detail
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Modal Struk --}}
        <template x-if="modalOpen">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
                <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6 relative">
                    <button @click="modalOpen = false" class="absolute top-3 right-3 text-gray-500 text-2xl">&times;</button>
                    @foreach($transaksis as $trx)
                    <div x-show="selected === {{ $trx->id }}">
                        <h3 class="text-center font-bold text-lg mb-3">Struk Transaksi</h3>
                        <p><strong>Tanggal:</strong> {{ $trx->tanggal->format('d-m-Y H:i') }}</p>
                        <p><strong>Pengirim:</strong> {{ $trx->user->name }}</p>
                        <p><strong>Toko:</strong> {{ $trx->mitraStore->nama }} ({{ $trx->mitraStore->kode }})</p>
                        <p><strong>ID Transaksi:</strong> TX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</p>

                        <table class="w-full mt-4 text-sm border-t pt-3">
                            <thead class="text-left border-b">
                                <tr>
                                    <th>Produk</th>
                                    <th>Kode</th>
                                    <th class="text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($trx->details as $d)
                                <tr>
                                    <td>{{ $d->product->nama }}</td>
                                    <td>{{ $d->product->kode }}</td>
                                    <td class="text-right">{{ $d->jumlah }} {{ $d->product->satuan }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endforeach
                </div>
            </div>
        </template>
    </div>

    {{-- RETUR --}}
    <div x-show="tab === 'retur'" class="overflow-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">Pengirim</th>
                    <th class="px-4 py-2">Toko</th>
                    <th class="px-4 py-2">Produk</th>
                    <th class="px-4 py-2">Jumlah</th>
                    <th class="px-4 py-2">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @foreach($returs as $r)
                <tr>
                    <td class="px-4 py-2">{{ $r->created_at->format('d-m-Y H:i') }}</td>
                    <td class="px-4 py-2">{{ $r->user->name ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $r->mitraStore->nama ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $r->product->nama ?? '-' }}</td>
                    <td class="px-4 py-2">{{ $r->jumlah }}</td>
                    <td class="px-4 py-2">
                        <button @click="selected = 'retur_{{ $r->id }}'; modalOpen = true" class="text-blue-600 hover:underline">Detail</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Modal Detail Retur --}}
        <template x-if="modalOpen">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
                <div class="bg-white rounded-xl shadow-lg w-full max-w-lg p-6 relative">
                    <button @click="modalOpen = false" class="absolute top-3 right-3 text-gray-500 text-2xl">&times;</button>
                    @foreach($returs as $r)
                    <div x-show="selected === 'retur_{{ $r->id }}'">
                        <h3 class="text-center font-bold text-lg mb-3">Detail Retur</h3>
                        <p><strong>Tanggal:</strong> {{ $r->created_at->format('d-m-Y H:i') }}</p>
                        <p><strong>Pengirim:</strong> {{ $r->user->name }}</p>
                        <p><strong>Toko:</strong> {{ $r->mitraStore->nama }} ({{ $r->mitraStore->kode }})</p>
                        <p><strong>Produk:</strong> {{ $r->product->nama }} ({{ $r->product->kode }})</p>
                        <p><strong>Jumlah:</strong> {{ $r->jumlah }} {{ $r->product->satuan }}</p>
                        <p><strong>Catatan:</strong> {{ $r->catatan ?? '-' }}</p>
                        @if($r->bukti_foto)
                        <div class="mt-4">
                            <p class="font-medium mb-1">Bukti Foto:</p>
                            <a href="{{ asset('storage/' . $r->bukti_foto) }}" target="_blank">
                                <img src="{{ asset('storage/' . $r->bukti_foto) }}" alt="Bukti Retur" class="w-40 rounded border shadow-md hover:scale-105 transition-transform">
                            </a>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </template>
    </div>
</div>
@endsection
