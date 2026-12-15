<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    // Mengarahkan pengguna ke Google
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    // Login atau registrasi melalui Google
    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            $googleId = $googleUser->getId();
            $email = $googleUser->getEmail();

            // Validasi data Google
            if (
                !$googleId ||
                !$email ||
                !($googleUser->user['email_verified'] ?? false)
            ) {
                return redirect()->route('login')
                    ->with('error', 'Email Google tidak valid atau belum terverifikasi.');
            }

            // Cari akun berdasarkan Google ID
            $user = User::where('google_id', $googleId)->first();

            // Jika akun Google sudah terhubung
            if ($user) {
                Auth::login($user);

                return redirect()->route('home');
            }

            // Cek apakah email sudah digunakan
            if (User::where('email', $email)->exists()) {
                return redirect()->route('login')
                    ->with('error', 'Email sudah terdaftar. Silakan login menggunakan metode sebelumnya.');
            }

            // Simpan data Google sementara di session
            Session::put('google_register', [
                'google_id' => $googleId,
                'name' => $googleUser->getName() ?? 'Pengguna Google',
                'email' => $email,
                'foto' => $googleUser->getAvatar(),
            ]);

            // Arahkan ke halaman lengkapi data
            return redirect()->route('google.register.form');

        } catch (\Exception $e) {

            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal. Silakan coba lagi.');
        }
    }
}