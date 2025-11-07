@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data Toko Mitra</h2>
        <a href="{{ route('mitra.create') }}" class="bg-red-600 text-white px-5 py-2 rounded-lg hover:bg-red-700 transition font-medium shadow">
            + Tambah
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 bg-green-100 text-green-700 rounded-md">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto border border-gray-200 rounded-md overflow-hidden">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-5 py-3 text-left text-sm font-semibold border-b">Kode</th>
                    <th class="px-5 py-3 text-left text-sm font-semibold border-b">Nama</th>
                    <th class="px-5 py-3 text-left text-sm font-semibold border-b">Alamat</th>
                    <th class="px-5 py-3 text-left text-sm font-semibold border-b">Google Maps</th>
                    <th class="px-5 py-3 text-center text-sm font-semibold border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm text-gray-700 divide-y divide-gray-100">
                @foreach($mitraStores as $mitra)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3 font-mono text-red-600">{{ $mitra->kode }}</td>
                    <td class="px-5 py-3 font-medium">{{ $mitra->nama }}</td>
                    <td class="px-5 py-3">{{ $mitra->alamat }}</td>
                    <td class="px-5 py-3">
                        @if($mitra->maps_url)
                            <a href="{{ $mitra->maps_url }}" target="_blank" class="inline-block px-3 py-1 bg-blue-100 text-blue-600 rounded-full text-xs font-semibold hover:bg-blue-200">
                                Buka Maps
                            </a>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        <div class="flex justify-center space-x-3">
                            <a href="{{ route('mitra.edit', $mitra->id) }}" class="text-blue-600 hover:text-blue-800 font-medium">Edit</a>
                            <form action="{{ route('mitra.destroy', $mitra->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus toko ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
