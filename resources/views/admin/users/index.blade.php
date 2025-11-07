@extends('layouts.admin')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-md">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Data User</h2>
        <a href="{{ route('admin.users.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg font-medium transition shadow">
            + Tambah User
        </a>
    </div>

    <div class="mb-4">
        <input type="text" placeholder="Cari user..." class="w-64 px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm focus:ring focus:outline-none" />
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full table-auto border border-gray-200 rounded-md overflow-hidden text-sm">
            <thead class="bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-5 py-3 text-left font-semibold border-b">No</th>
                    <th class="px-5 py-3 text-left font-semibold border-b">Nama</th>
                    <th class="px-5 py-3 text-left font-semibold border-b">Alamat</th>
                    <th class="px-5 py-3 text-left font-semibold border-b">Kontak</th>
                    <th class="px-5 py-3 text-left font-semibold border-b">Role</th>
                    <th class="px-5 py-3 text-center font-semibold border-b">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-100">
                @forelse($users as $index => $user)
                <tr class="hover:bg-gray-50">
                    <td class="px-5 py-3">{{ $index + 1 }}</td>
                    <td class="px-5 py-3 font-medium">{{ $user->name }}</td>
                    <td class="px-5 py-3">{{ $user->alamat }}</td>
                    <td class="px-5 py-3">{{ $user->kontak }}</td>
                    <td class="px-5 py-3">{{ ucfirst($user->role) }}</td>
                    <td class="px-5 py-3 text-center">
                        <div class="flex justify-center space-x-3">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">Edit</a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-6 text-center text-gray-400">Tidak ada data user.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>


</div>
@endsection
