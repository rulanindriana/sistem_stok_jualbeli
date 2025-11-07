<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header img {
            height: 50px;
            margin-bottom: 5px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            margin-top: 5px;
        }
        .info p {
            margin: 2px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            padding: 6px;
            border-bottom: 1px solid #ccc;
            font-size: 12px;
        }
        th {
            background-color: #f5f5f5;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 20px;
            text-align: center;
            font-style: italic;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/yuasafood-logo.png') }}" alt="Yuasafood Logo">
        <div class="title">STRUK TRANSAKSI</div>
    </div>

    <div class="info">
        <p><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d-m-Y H:i') }}</p>
        <p><strong>Toko:</strong> {{ $transaksi->mitraStore->nama }} ({{ $transaksi->mitraStore->kode }})</p>
        <p><strong>Pengirim:</strong> {{ $transaksi->user->name }}</p>
        <p><strong>ID Transaksi:</strong> TX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Produk</th>
                <th>Kode</th>
                <th class="text-center">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi->details as $detail)
            <tr>
                <td>{{ $detail->product->nama }}</td>
                <td>{{ $detail->product->kode }}</td>
                <td class="text-center">{{ $detail->jumlah }} {{ $detail->product->satuan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Terima kasih telah melakukan transaksi. Data ini telah tercatat di sistem.
    </div>
</body>
</html>
