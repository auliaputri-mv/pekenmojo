<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\Order;

class AkunController extends Controller
{
    // Menampilkan halaman akun
    public function index()
    {
        $user = Auth::user();

        // Mengambil pesanan terbaru beserta seluruh produk di dalamnya
        $pesananTerbaru = Order::where('user_id', $user->id)
            ->with([
                'details.produk.fotos',
                'details.varian',
            ])
            ->latest()
            ->first();

        return view('users.user.akun.index', compact(
            'user',
            'pesananTerbaru'
        ));
    }

    // Menampilkan form edit profil
    public function edit()
    {
        $user = Auth::user();

        return view('users.user.akun.edit', compact('user'));
    }

    // Menyimpan perubahan profil
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto baru
        if ($request->hasFile('foto')) {

            // Hapus foto lama
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('foto-profil', 'public');
        }

        $user->update($validated);

        return redirect()->route('akun.index')
            ->with('success', 'Profil berhasil diperbarui!');
    }

    // Mengganti password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required'],
            'password' => [
                'required',
                'confirmed',
                \Illuminate\Validation\Rules\Password::min(8)
                    ->mixedCase()
                    ->numbers(),
            ],
        ]);

        $user = Auth::user();

        // Memeriksa password lama
        if (!Hash::check($request->password_lama, $user->password)) {
            return back()->withErrors([
                'password_lama' => 'Password lama tidak sesuai.',
            ]);
        }

        // Menyimpan password baru
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password berhasil diperbarui!');
    }
}