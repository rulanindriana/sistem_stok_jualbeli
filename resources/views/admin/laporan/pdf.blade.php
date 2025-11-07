<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
    </style>
</head>
<body>

    <div style="text-align: center;">
        <img src="{{ $logoPath }}" alt="Logo" width="120">
        <h2 style="margin: 10px 0;">LAPORAN TRANSAKSI PRODUK</h2>
        <p>{{ $periode }}</p>
    </div>

    <h4>Transaksi Titip Jual</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Toko</th>
                <th>Produk</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $trx)
                <tr>
                    <td>{{ $trx->tanggal->format('d-m-Y H:i') }}</td>
                    <td>{{ $trx->user->name ?? '-' }}</td>
                    <td>{{ $trx->mitraStore->nama ?? '-' }}</td>
                    <td>
                        @foreach($trx->details as $d)
                            • {{ $d->product->nama }} ({{ $d->jumlah }})<br>
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 style="margin-top: 20px;">Transaksi Retur</h4>
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pengirim</th>
                <th>Toko</th>
                <th>Produk</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($returs as $r)
                <tr>
                    <td>{{ $r->created_at->format('d-m-Y H:i') }}</td>
                    <td>{{ $r->user->name ?? '-' }}</td>
                    <td>{{ $r->mitraStore->nama ?? '-' }}</td>
                    <td>{{ $r->product->nama ?? '-' }}</td>
                    <td>{{ $r->jumlah }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
