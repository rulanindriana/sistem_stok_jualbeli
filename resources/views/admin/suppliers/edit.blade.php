@extends('layouts.admin')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-semibold mb-6 text-gray-800">Edit Supplier</h2>

    <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Supplier</label>
                <input type="text" name="nama" value="{{ old('nama', $supplier->nama) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <input type="text" name="alamat" value="{{ old('alamat', $supplier->alamat) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kontak</label>
                <input type="text" name="kontak" value="{{ old('kontak', $supplier->kontak) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-red-500 focus:border-red-500" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $supplier->email) }}"
                    class="w-full border border-gray-300 rounded px-4 py-2 focus:ring-red-500 focus:border-red-500">
            </div>
        </div>

        <div class="mt-8 flex justify-end">
            <a href="{{ route('suppliers.index') }}" class="px-4 py-2 text-gray-600 border border-gray-300 rounded hover:bg-gray-100 mr-3">Batal</a>
            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700">Update</button>
        </div>
    </form>
</div>
@endsection
