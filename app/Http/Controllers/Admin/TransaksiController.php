<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Retur;
use App\Models\MitraStore;
use App\Models\User;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        // Titip Jual (Query Builder)
        $queryTitip = Transaction::with(['user', 'mitraStore', 'details.product']);
        
        // Retur (Query Builder juga)
        $queryRetur = Retur::with(['user', 'mitraStore', 'product']);

        // Filter Toko
        if ($request->filled('mitra_store_id')) {
            $queryTitip->where('mitra_store_id', $request->mitra_store_id);
            $queryRetur->where('mitra_store_id', $request->mitra_store_id);
        }

        // Filter Pengirim
        if ($request->filled('user_id')) {
            $queryTitip->where('user_id', $request->user_id);
            $queryRetur->where('user_id', $request->user_id);
        }

        // Eksekusi query setelah filtering
        return view('admin.transaksi.index', [
            'transaksis' => $queryTitip->latest()->get(),
            'returs' => $queryRetur->latest()->get(),
            'mitraStores' => MitraStore::all(),
            'users' => User::all(),
        ]);
    }

}
