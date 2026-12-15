<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
{
    $produkPopuler = Produk::with([
        'umkm',
        'fotos',
        'varian',
        'subkategori',
    ])
    ->where('status', true)
    ->where('is_unggulan', true)
    ->orderBy('urutan_unggulan', 'asc')
    ->latest()
    ->take(10)
    ->get();

    $produkPopulerData = $produkPopuler->map(function ($produk) {
        $varian = $produk->varian
            ->where('status', true)
            ->sortBy('harga')
            ->first();

        $foto = $produk->fotos->first();

        return [
            'nama' => $produk->nama_produk,
            'slug' => $produk->slug,
            'deskripsi' => $produk->deskripsi,
            'toko' => $produk->umkm?->nama_umkm ?? 'Toko Mojokerto',
            'foto' => $foto
                ? asset('storage/' . $foto->foto)
                : asset('images/no-image.png'),
            'harga' => $varian?->harga,
        ];
    });

    return view('users.user.home', compact(
        'produkPopuler',
        'produkPopulerData'
    ));
}
}
