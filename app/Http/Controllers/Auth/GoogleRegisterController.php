<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class GoogleRegisterController extends Controller
{
    // Menampilkan form lengkapi data
    public function show()
    {
        $googleData = Session::get('google_register');

        if (!$googleData) {
            return redirect()->route('login')
                ->with('error', 'Silakan login menggunakan Google terlebih dahulu.');
        }

        return view('users.auth.google-register', compact('googleData'));
    }

    // Menyimpan registrasi pengguna Google
    public function store(Request $request)
    {
        $googleData = Session::get('google_register');

        if (!$googleData) {
            return redirect()->route('login')
                ->with('error', 'Sesi registrasi berakhir. Silakan login kembali.');
        }

        $request->validate([
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:2000'],
        ], [
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 20 karakter.',
            'alamat.required' => 'Alamat wajib diisi.',
        ]);

        // Pastikan email belum digunakan
        if (User::where('email', $googleData['email'])->exists()) {
            Session::forget('google_register');

            return redirect()->route('login')
                ->with('error', 'Email sudah terdaftar. Silakan login.');
        }

        // Buat akun setelah data lengkap
        $user = User::create([
            'name' => $googleData['name'],
            'email' => $googleData['email'],
            'google_id' => $googleData['google_id'],
            'password' => Str::random(40),
            'email_verified_at' => now(),
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
            'foto' => $googleData['foto'],
            'role' => 'user',
        ]);

        // Hapus data sementara
        Session::forget('google_register');

        // Login setelah registrasi berhasil
        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Registrasi berhasil! Selamat datang di Peken Mojo.');
    }
}