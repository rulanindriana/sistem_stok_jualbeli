<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductStock;
use Illuminate\Http\Request;

class ProductStockController extends Controller
{
    public function index(Request $request)
    {
        $stocks = ProductStock::with('product.supplier')
            ->when($request->from, function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->from);
            })
            ->when($request->to, function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->to);
            })
            ->latest()
            ->get();

        return view('admin.product_stocks.index', compact('stocks'));
    }

}
