@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Edit Toko Mitra</h2>

    <form action="{{ route('mitra.update', $mitra->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama Toko</label>
            <input type="text" name="nama" value="{{ $mitra->nama }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Alamat Lengkap</label>
            <textarea name="alamat" rows="3" class="w-full border border-gray-300 rounded px-3 py-2" required>{{ $mitra->alamat }}</textarea>
        </div>

        <div class="mb-6">
            <label class="block text-sm font-medium mb-1">Link Google Maps</label>
            <input type="url" name="maps_url" value="{{ $mitra->maps_url }}" class="w-full border border-gray-300 rounded px-3 py-2">
        </div>

        <div class="flex justify-end">
            <a href="{{ route('mitra.index') }}" class="px-4 py-2 text-gray-600 border border-gray-300 rounded mr-2">Batal</a>
            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Update</button>
        </div>
    </form>
</div>
@endsection
