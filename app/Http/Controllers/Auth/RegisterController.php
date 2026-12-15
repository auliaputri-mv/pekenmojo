<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    // Menampilkan form lengkapi data
    public function showCompleteForm()
    {
        if (
            !session()->has('register_email') ||
            !session()->has('register_password')
        ) {
            return redirect()->route('login');
        }

        return view('users.auth.register-complete', [
            'email' => session('register_email')
        ]);
    }

    // Membuat akun baru
    public function completeRegistration(Request $request)
    {
        if (
            !session()->has('register_email') ||
            !session()->has('register_password')
        ) {
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
        ]);

        $email = session('register_email');

        // Cek ulang email
        if (User::where('email', $email)->exists()) {
            session()->forget([
                'register_email',
                'register_password',
            ]);

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Email sudah terdaftar. Silakan login.',
                ]);
        }

        // Upload foto profil
        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')
                ->store('foto-profil', 'public');
        }

        // Simpan akun
        $user = User::create([
            'name' => $validated['name'],
            'email' => $email,
            'password' => session('register_password'),
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'foto' => $fotoPath,
            'role' => 'user',
        ]);

        // Hapus session registrasi
        session()->forget([
            'register_email',
            'register_password',
        ]);

        // Login otomatis
        auth()->login($user);

        $request->session()->regenerate();

        return redirect()->route('home')
            ->with('success', 'Akun berhasil dibuat!');
    }
}