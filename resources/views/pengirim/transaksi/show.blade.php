@extends('layouts.pengirim')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 shadow rounded text-sm font-mono">
    <h2 class="text-xl font-bold text-center mb-2">STRUK TRANSAKSI</h2>
    <hr class="mb-2">

    <div class="mb-3">
        <p>Tanggal      : {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y H:i') }}</p>
        <p>Toko        : {{ $transaksi->mitraStore->nama }} ({{ $transaksi->mitraStore->kode }})</p>
        <p>Pengirim    : {{ $transaksi->user->name }}</p>
        <p>ID Transaksi: TX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <hr class="mb-2">

    <table class="w-full text-left text-xs mb-3">
        <thead>
            <tr class="border-b">
                <th class="pb-1">Produk</th>
                <th class="pb-1">Kode</th>
                <th class="pb-1 text-right">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
            <tr>
                <td>{{ $detail->product->nama }}</td>
                <td>{{ $detail->product->kode }}</td>
                <td class="text-right">{{ $detail->jumlah }} {{ $detail->product->satuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="mb-2">

    <div class="text-center text-xs text-gray-600 mt-3">
        Terima kasih telah melakukan transaksi.<br>
        Data ini tercatat pada sistem.
    </div>
</div>
@endsection
