<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        return view('login');
    }

    // 2. Proses Login (Menggunakan Username)
    public function processLogin(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'username' => ['required'], // Wajib diisi
            'password' => ['required'], // Wajib diisi
        ]);

        // Coba login otomatis
        if (Auth::attempt($credentials)) {
            // Jika sukses, buat ulang session ID (keamanan)
            $request->session()->regenerate();

            // Arahkan ke dashboard
            return redirect()->intended('dashboard');
        }

        // Jika gagal, kembalikan ke halaman login dengan pesan error
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username'); // Username tetap ada di form agar tidak ketik ulang
    }

    // 3. Proses Logout
    public function logout(Request $request)
    {
        // Logout user dari sistem
        Auth::logout();

        // Matikan session yang aktif
        $request->session()->invalidate();

        // Buat ulang token CSRF (mencegah serangan keamanan)
        $request->session()->regenerateToken();

        // Arahkan kembali ke halaman login
        return redirect('/login');
    }
}
