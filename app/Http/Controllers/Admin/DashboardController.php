<?php


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\MitraStore;
use App\Models\User;
use App\Models\Transaction;
use App\Models\Retur;

class DashboardController extends Controller
{

    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk' => Product::count(),
            'totalToko' => MitraStore::count(),
            'totalPengirim' => User::count(),
            'totalTitip' => Transaction::count(),
            'totalRetur' => Retur::count(),
            'recentTransaksi' => Transaction::latest()->with(['user', 'mitraStore'])->take(5)->get(),
            'recentRetur' => Retur::latest()->with(['user', 'mitraStore', 'product'])->take(5)->get(),
        ]);
    }

}
