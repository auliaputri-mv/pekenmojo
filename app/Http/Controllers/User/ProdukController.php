<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Subkategori;
use App\Models\Produk;

class ProdukController extends Controller
{
    // Menampilkan semua produk
    public function index()
    {
        $produks = Produk::with([
            'subkategori',
            'umkm',
            'fotos',
            'varian' => function ($query) {
                $query->where('status', true);
            }
        ])
        ->where('status', true)
        ->latest()
        ->get();

        return view('users.user.produk.index', compact('produks'));
    }

    // Menampilkan produk berdasarkan kategori
    public function kategori($kategoriSlug)
    {
        $kategori = Kategori::with('subkategoris')
            ->where('slug', $kategoriSlug)
            ->firstOrFail();

        $produks = Produk::with([
            'subkategori',
            'umkm',
            'fotos',
            'varian' => function ($query) {
                $query->where('status', true);
            }
        ])
        ->where('status', true)
        ->whereHas('subkategori', function ($query) use ($kategori) {
            $query->where('kategori_id', $kategori->id);
        })
        ->latest()
        ->get();

        return view('users.user.produk.index', compact(
            'kategori',
            'produks'
        ));
    }

    // Menampilkan produk berdasarkan subkategori
    public function subkategori($kategoriSlug, $subkategoriSlug)
    {
        $kategori = Kategori::with('subkategoris')
            ->where('slug', $kategoriSlug)
            ->firstOrFail();

        $subkategori = $kategori->subkategoris()
            ->where('slug', $subkategoriSlug)
            ->firstOrFail();

        $produks = Produk::with([
            'subkategori',
            'umkm',
            'fotos',
            'varian' => function ($query) {
                $query->where('status', true);
            }
        ])
        ->where('status', true)
        ->where('subkategori_id', $subkategori->id)
        ->latest()
        ->get();

        return view('users.user.produk.index', compact(
            'kategori',
            'subkategori',
            'produks'
        ));
    }

    // Menampilkan detail produk
public function show($slug)
{
    $produk = Produk::with([
        'umkm',
        'subkategori',
        'fotos',
        'varian' => function ($query) {
            $query->where('status', true);
        },
        'ulasans.user',
    ])
    ->withAvg('ulasans', 'rating')
    ->withCount('ulasans')
    ->where('slug', $slug)
    ->where('status', true)
    ->firstOrFail();

    $umkm = $produk->umkm;

    return view('users.user.produk.detail', compact(
        'produk',
        'umkm'
    ));
}
}