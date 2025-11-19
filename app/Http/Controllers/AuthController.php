<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // PENTING: Import ini!
use Illuminate\Support\Facades\Hash; // <--- WAJIB TAMBAH INI (Untuk enkripsi password)
use App\Models\User; // <--- WAJIB TAMBAH INI (Untuk panggil tabel User)

class AuthController extends Controller
{
    // 1. Tampilkan Form Login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Cek apakah email & password benar
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Security: Buat session baru
            return redirect()->intended('/products'); // Arahkan ke halaman produk
        }

        // Jika salah, kembalikan ke form login dengan error
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // 1. Tampilkan Form Register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // 2. Proses Simpan User Baru
    public function register(Request $request)
    {
        // Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users', // Email tidak boleh kembar
            'password' => 'required|min:6|confirmed'  // Password harus sama dengan konfirmasi
        ]);

        // Buat User Baru di Database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password) // Enkripsi password
        ]);

        // Setelah daftar, langsung arahkan ke login (atau bisa langsung auto-login)
        return redirect('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // 3. Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}