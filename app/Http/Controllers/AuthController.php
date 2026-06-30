<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin(): View
    {
        return view('auth.login');
    }

    // Proses login pengguna
    public function login(Request $request): RedirectResponse
    {
        // Validasi input email dan password
        $credentials = $request->validate([
            'email' => ['required', 'email'], // Email wajib dan harus format email
            'password' => ['required'], // Password wajib
        ]);

        // Coba autentikasi dengan kredensial yang diberikan
        // Parameter kedua adalah untuk fitur "remember me"
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // Regenerasi session ID untuk mencegah session fixation attack
            $request->session()->regenerate();

            // Redirect ke halaman yang dituju sebelumnya atau ke dashboard
            return redirect()->intended(route('dashboard'));
        }

        // Jika login gagal, kembali ke form dengan error
        return back()
            ->withInput($request->only('email')) // Kembalikan email yang diinput
            ->withErrors(['email' => 'Email atau password salah.']); // Tampilkan pesan error
    }

    // Proses logout pengguna
    public function logout(Request $request): RedirectResponse
    {
        // Logout user dari sistem
        Auth::logout();

        // Invalidate session yang sedang aktif untuk keamanan
        $request->session()->invalidate();
        
        // Regenerate CSRF token untuk mencegah CSRF attack
        $request->session()->regenerateToken();

        // Redirect ke halaman login setelah logout
        return redirect()->route('login');
    }
}