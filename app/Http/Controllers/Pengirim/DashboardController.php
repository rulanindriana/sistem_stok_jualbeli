<?php

namespace App\Http\Controllers\Pengirim;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Retur;
use App\Models\MitraStore;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id(); // atau Auth::id();


        $totalTitip = Transaction::where('user_id', $userId)->count();
        $totalRetur = Retur::where('user_id', $userId)->count();

        $totalToko = MitraStore::whereIn('id', function ($query) use ($userId) {
            $query->select('mitra_store_id')
                ->from('transactions')
                ->where('user_id', $userId)
                ->whereNotNull('mitra_store_id');
        })->count();
        
        return view('pengirim.dashboard', compact('totalTitip', 'totalRetur', 'totalToko'));
    }
}
