@extends('layouts.admin')
@section('title', 'Dashboard Admin')

@section('content')

<div class="p-6 space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-sm text-gray-500 mb-4">Statistik dan aktivitas terkini sistem distribusi Yuasafood.</p>

    {{-- Ringkasan Statistik --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="flex items-center bg-white p-5 rounded-xl shadow-md border-l-4 border-blue-600">
            <div class="flex-shrink-0 bg-blue-100 p-3 rounded-full">
                <i class="fas fa-box text-blue-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-sm text-gray-500">Total Produk</h2>
                <p class="text-2xl font-bold text-blue-700">{{ $totalProduk }}</p>
            </div>
        </div>
        <div class="flex items-center bg-white p-5 rounded-xl shadow-md border-l-4 border-green-600">
            <div class="flex-shrink-0 bg-green-100 p-3 rounded-full">
                <i class="fas fa-store text-green-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-sm text-gray-500">Toko Mitra</h2>
                <p class="text-2xl font-bold text-green-700">{{ $totalToko }}</p>
            </div>
        </div>
        <div class="flex items-center bg-white p-5 rounded-xl shadow-md border-l-4 border-yellow-600">
            <div class="flex-shrink-0 bg-yellow-100 p-3 rounded-full">
                <i class="fas fa-users text-yellow-600 text-xl"></i>
            </div>
            <div class="ml-4">
                <h2 class="text-sm text-gray-500">Pengirim</h2>
                <p class="text-2xl font-bold text-yellow-700">{{ $totalPengirim }}</p>
            </div>
        </div>
    </div>

    {{-- Aktivitas Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Transaksi Titip Terbaru --}}
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Transaksi Titip Terbaru</h3>
            <div class="max-h-64 overflow-y-auto pr-2"> {{-- Scroll di sini --}}
                <ul class="divide-y text-sm text-gray-700">
                    @foreach($recentTransaksi->take(5) as $trx)
                        <li class="py-2">
                            <strong>{{ $trx->user->name ?? '-' }}</strong> → 
                            <span class="text-indigo-600">{{ $trx->mitraStore->nama ?? '-' }}</span><br>
                            <span class="text-xs text-gray-500">{{ $trx->tanggal->format('d-m-Y H:i') }}</span>
                        </li>
                    @endforeach
                    @if($recentTransaksi->count() > 5)
                        <li class="py-2 text-center">
                            <a href="{{ route('admin.transaksi.index') }}" class="text-blue-600 hover:underline text-sm">Lihat semua</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Retur Terbaru --}}
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-gray-700 mb-3">Retur Terbaru</h3>
            <div class="max-h-64 overflow-y-auto pr-2"> {{-- Scroll di sini --}}
                <ul class="divide-y text-sm text-gray-700">
                    @foreach($recentRetur->take(5) as $r)
                        <li class="py-2">
                            <strong>{{ $r->user->name ?? '-' }}</strong> retur 
                            <strong class="text-red-600">{{ $r->product->nama ?? '-' }}</strong> ke 
                            <span class="text-indigo-600">{{ $r->mitraStore->nama ?? '-' }}</span><br>
                            <span class="text-xs text-gray-500">{{ $r->created_at->format('d-m-Y H:i') }}</span>
                        </li>
                    @endforeach
                    @if($recentRetur->count() > 5)
                        <li class="py-2 text-center">
                            <a href="{{ route('admin.transaksi.index') }}?tab=retur" class="text-blue-600 hover:underline text-sm">Lihat semua</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
