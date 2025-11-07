<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
        public function showLogin()
    {
        return view('auth.login');
    }


    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // Redirect berdasarkan role
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            } elseif ($user->role === 'pengirim') {
                return redirect()->route('pengirim.dashboard');
            } else {
                Auth::logout(); // role tidak diizinkan
                return redirect()->route('login')->withErrors(['login' => 'Role tidak dikenali']);
            }
        }

        return back()->withErrors(['login' => 'Email atau password salah']);
    }
}