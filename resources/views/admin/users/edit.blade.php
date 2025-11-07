@extends('layouts.admin')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-semibold mb-4">Edit User</h2>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Nama</label>
            <input type="text" name="name" value="{{ $user->name }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <input type="text" name="alamat" value="{{ $user->alamat }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Kontak</label>
            <input type="text" name="kontak" value="{{ $user->kontak }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ $user->email }}" class="w-full border border-gray-300 rounded px-3 py-2" required>
        </div>


        <div class="flex justify-end">
            <div class="flex justify-end mt-6">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-gray-600 border border-gray-300 rounded mr-2 hover:bg-gray-100 transition">Batal</a>
                <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">Update</button>
            </div>
        </div>
    </form>
</div>
@endsection
