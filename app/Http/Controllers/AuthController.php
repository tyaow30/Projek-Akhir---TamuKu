<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login'); // Pastikan file blade login lu ada di resources/views/auth/login.blade.php
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Cek apakah email yang dimasukkan adalah email admin khusus lu
        if ($credentials['email'] !== 'admin@tamuku.com') { // Ganti pake email admin mau lu
            return back()->with('error', 'Maaf, Anda bukan admin sistem.');
        }

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/events'); // Balikin ke halaman pilih acara
        }

        return back()->with('error', 'Password salah!');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}