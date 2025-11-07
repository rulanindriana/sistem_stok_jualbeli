@extends('layouts.pengirim')

@section('content')
<div class="bg-white p-6 rounded-xl shadow-md">
    <h1 class="text-2xl font-bold text-gray-800 mb-1">Selamat Datang, {{ auth()->user()->name }}</h1>
    <p class="text-sm text-gray-500 mb-6">Berikut ringkasan aktivitas distribusi produk Anda.</p>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="flex items-center bg-red-50 p-5 rounded-xl border-l-4 border-red-500 shadow">
            <div class="flex-shrink-0 bg-red-100 p-3 rounded-full">
                <i class="fas fa-box text-red-500 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-sm text-gray-500">Total Transaksi Titip</h2>
                <p class="text-2xl font-bold text-red-600">{{ $totalTitip }}</p>
            </div>
        </div>
        <div class="flex items-center bg-yellow-50 p-5 rounded-xl border-l-4 border-yellow-500 shadow">
            <div class="flex-shrink-0 bg-yellow-100 p-3 rounded-full">
                <i class="fas fa-undo text-yellow-500 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-sm text-gray-500">Total Retur</h2>
                <p class="text-2xl font-bold text-yellow-600">{{ $totalRetur }}</p>
            </div>
        </div>
        <div class="flex items-center bg-green-50 p-5 rounded-xl border-l-4 border-green-500 shadow">
            <div class="flex-shrink-0 bg-green-100 p-3 rounded-full">
                <i class="fas fa-store text-green-500 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-sm text-gray-500">Toko Mitra Aktif</h2>
                <p class="text-2xl font-bold text-green-600">{{ $totalToko }}</p>
            </div>
        </div>
    </div>

    {{-- Akses Cepat --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="p-4 bg-red-100 hover:bg-red-200 rounded-lg transition">
            <h2 class="text-lg font-semibold text-red-700">Transaksi Titip</h2>
            <p class="text-gray-600 text-sm mt-2">Catat dan kelola produk yang dititipkan ke toko mitra.</p>
        </div>

        <div class="p-4 bg-green-100 hover:bg-green-200 rounded-lg transition">
            <h2 class="text-lg font-semibold text-green-700">Riwayat Transaksi</h2>
            <p class="text-gray-600 text-sm mt-2">Lihat catatan transaksi yang telah dilakukan.</p>
        </div>

        <div class="p-4 bg-yellow-100 hover:bg-yellow-200 rounded-lg transition">
            <h2 class="text-lg font-semibold text-yellow-700">Data Retur</h2>
            <p class="text-gray-600 text-sm mt-2">Unggah bukti retur barang dan berikan catatan kerusakan.</p>
        </div>
    </div>
</div>
@endsection
