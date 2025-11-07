@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-semibold mb-6">Tambah User</h2>

    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium mb-1">Nama</label>
                <input type="text" name="name" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
            </div>


            <div>
                <label class="block text-sm font-medium mb-1">Kontak</label>
                <input type="text" name="kontak" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Password</label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Role</label>
                <select name="role" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
                    <option value="admin">Admin</option>
                    <option value="pengirim">Pengirim</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Alamat</label>
                <input type="text" name="alamat" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring focus:border-red-400" required>
            </div>
        </div>

        <div class="flex justify-end mt-6">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-600 border border-gray-300 rounded mr-2 hover:bg-gray-100 transition">Batal</a>
            <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">Simpan</button>
        </div>
    </form>
</div>
@endsection
