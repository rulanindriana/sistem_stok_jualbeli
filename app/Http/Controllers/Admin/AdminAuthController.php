<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function logout()
    {
        Auth::guard('admin')->logout(); // atau Auth::guard('pengirim')->logout(); jika pakai guard custom
        return redirect()->route('login'); // pastikan route ini ada
    }
}
