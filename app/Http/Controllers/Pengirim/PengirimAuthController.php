<?php

namespace App\Http\Controllers\Pengirim;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PengirimAuthController extends Controller
{
    public function logout()
    {
        Auth::logout(); // logout default
        return redirect()->route('login');
    }

}