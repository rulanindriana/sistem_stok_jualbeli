<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Retur;

class RiwayatTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $transaksis = Transaction::with(['user', 'mitraStore', 'details.product'])
            ->when($start, fn($q) => $q->whereDate('tanggal', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('tanggal', '<=', $end))
            ->orderByDesc('tanggal')
            ->get();

        $returs = Retur::with(['user', 'mitraStore', 'product'])
            ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
            ->orderByDesc('created_at')
            ->get();

        return view('admin.riwayat.index', compact('transaksis', 'returs'));
    }

}
