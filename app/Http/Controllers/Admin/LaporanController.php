<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Retur;
use App\Models\User;
use App\Models\MitraStore;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $transaksis = Transaction::with(['user', 'mitraStore', 'details'])
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->mitra_store_id, fn($q) => $q->where('mitra_store_id', $request->mitra_store_id))
            ->when($request->start_date, fn($q) => $q->whereDate('tanggal', '>=', $request->start_date))
            ->when($request->end_date, fn($q) => $q->whereDate('tanggal', '<=', $request->end_date))
            ->get();

        $returs = Retur::with(['user', 'mitraStore', 'product'])
            ->when($request->user_id, fn($q) => $q->where('user_id', $request->user_id))
            ->when($request->mitra_store_id, fn($q) => $q->where('mitra_store_id', $request->mitra_store_id))
            ->when($request->start_date, fn($q) => $q->whereDate('created_at', '>=', $request->start_date))
            ->when($request->end_date, fn($q) => $q->whereDate('created_at', '<=', $request->end_date))
            ->get();

        return view('admin.laporan.index', [
            'transaksis' => $transaksis,
            'returs' => $returs,
            'users' => User::all(),
            'mitraStores' => MitraStore::all(),
        ]);
    }

    public function cetak(Request $request)
    {
        $start = $request->start_date;
        $end = $request->end_date;

        $transaksis = Transaction::with(['user', 'mitraStore', 'details.product'])
            ->when($start, fn($q) => $q->whereDate('tanggal', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('tanggal', '<=', $end))
            ->get();

        $returs = Retur::with(['user', 'mitraStore', 'product'])
            ->when($start, fn($q) => $q->whereDate('created_at', '>=', $start))
            ->when($end, fn($q) => $q->whereDate('created_at', '<=', $end))
            ->get();

        $periode = $start && $end ? 'Periode: ' . date('d M Y', strtotime($start)) . ' s/d ' . date('d M Y', strtotime($end)) : 'Semua Waktu';

        $pdf = Pdf::loadView('admin.laporan.pdf', [
            'transaksis' => $transaksis,
            'returs' => $returs,
            'periode' => $periode,
            'logoPath' => public_path('images/yuasafood-logo.png')
        ]);

        return $pdf->stream('laporan-transaksi.pdf');
    }
}
