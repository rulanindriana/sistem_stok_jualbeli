@extends('layouts.pengirim')

@section('content')

{{-- Header --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-3xl font-semibold text-gray-800">Transaksi Titip Jual</h1>
        <p class="text-sm text-gray-500">Kelola dan pantau seluruh aktivitas titip jual ke mitra toko</p>
    </div>
    <a href="{{ route('pengirim.transaksi.create') }}" class="inline-flex items-center bg-red-600 text-white px-5 py-2 rounded hover:bg-red-700 shadow">
        + Tambah Transaksi
    </a>
</div>

{{-- Riwayat Transaksi --}}
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-xl font-semibold mb-4 text-gray-700">Riwayat Transaksi</h2>

    {{-- Filter Form --}}
    <form method="GET" action="{{ route('pengirim.transaksi.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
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

    {{-- Tabel Transaksi --}}
    @if($transaksis->isEmpty())
        <div class="p-4 bg-yellow-100 text-yellow-800 rounded shadow-sm">
            Tidak ada data transaksi ditemukan.
        </div>
    @else
    <div x-data="{ modalOpen: false, selected: null }">
        <div class="overflow-x-auto rounded shadow">
            <table class="min-w-full text-sm text-left text-gray-700">
                <thead class="bg-gray-50 border-b font-semibold">
                    <tr>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Toko Mitra</th>
                        <th class="px-4 py-3">Jumlah Produk</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($transaksis as $trx)
                    <tr>
                        <td class="px-4 py-2">{{ $trx->tanggal->format('d-m-Y H:i') }}</td>
                        <td class="px-4 py-2">{{ $trx->mitraStore->nama }}</td>
                        <td class="px-4 py-2">{{ $trx->details->count() }} produk</td>
                        <td class="px-4 py-2">
                            <button @click="selected = {{ $trx->id }}; modalOpen = true"
                                class="text-blue-600 hover:underline">Lihat Detail</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $transaksis->links() }}</div>

        {{-- Modal Detail --}}
        <template x-if="modalOpen">
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-40">
                <div class="bg-white rounded-lg shadow-lg w-full max-w-lg p-6 relative">
                    <button @click="modalOpen = false"
                        class="absolute top-3 right-3 text-gray-500 text-2xl">&times;</button>

                    @foreach($transaksis as $trx)
                    <div x-show="selected === {{ $trx->id }}">
                        <h3 class="text-center font-bold text-lg mb-2">STRUK TRANSAKSI</h3>
                        <hr class="mb-2">
                        <p><strong>Tanggal:</strong> {{ $trx->tanggal->format('d-m-Y H:i') }}</p>
                        <p><strong>Toko:</strong> {{ $trx->mitraStore->nama }} ({{ $trx->mitraStore->kode }})</p>
                        <p><strong>ID Transaksi:</strong> TX-{{ str_pad($trx->id, 5, '0', STR_PAD_LEFT) }}</p>

                        <table class="w-full mt-3 text-sm border-t pt-2">
                            <thead class="text-left font-medium border-b">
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

                        <div class="text-center mt-4">
                            <a href="{{ route('pengirim.transaksi.pdf', $trx->id) }}" target="_blank"
                                class="inline-block bg-gray-700 text-white px-4 py-2 rounded hover:bg-gray-800">
                                Download PDF
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </template>
    </div>
    @endif
</div>

{{-- HTML2Canvas untuk download PNG (optional) --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function downloadAsImage(id) {
    const el = document.getElementById(id);
    html2canvas(el).then(canvas => {
        const link = document.createElement('a');
        link.download = `${id}.png`;
        link.href = canvas.toDataURL();
        link.click();
    });
}
</script>

@endsection
