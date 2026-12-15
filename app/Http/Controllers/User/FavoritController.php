<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class FavoritController extends Controller
{
    public function index()
    {
        $produks = auth()->user()
            ->favoritProduk()
            ->with(['umkm', 'fotos', 'varian'])
            ->latest('favorit_produk.created_at')
            ->paginate(12);

        return view('users.user.akun.favorit.index', compact('produks'));
    }

    public function toggle($id)
    {
        $user = auth()->user();

        $produk = Produk::findOrFail($id);

        if ($user->favoritProduk()->where('produks.id', $produk->id)->exists()) {
            $user->favoritProduk()->detach($produk->id);

            return back()->with('success', 'Produk dihapus dari favorit.');
        }

        $user->favoritProduk()->attach($produk->id);

        return back()->with('success', 'Produk berhasil ditambahkan ke favorit.');
    }
}