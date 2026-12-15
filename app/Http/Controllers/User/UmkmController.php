<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    // Menampilkan halaman daftar UMKM
    // Halaman daftar UMKM
    public function index()
{
    // Mengambil data UMKM beserta produk dan kategorinya
    $umkms = Umkm::with([
        'produk.subkategori.kategori'
    ])
    ->where('status', true)
    ->latest()
    ->get();

    // Mengambil daftar kategori aktif
    $kategoris = Kategori::where('status', true)->get();

    // Mengambil daftar kecamatan dari data UMKM
    $kecamatans = Umkm::where('status', true)
        ->whereNotNull('kecamatan')
        ->distinct()
        ->orderBy('kecamatan')
        ->pluck('kecamatan');

    return view('users.user.umkm.index', compact(
        'umkms',
        'kategoris',
        'kecamatans'
    ));
}

    // Halaman detail UMKM
    public function show($slug)
    {
        $umkm = Umkm::with([
            'produk.subkategori.kategori'
        ])
        ->where('slug', $slug)
        ->where('status', true)
        ->firstOrFail();

        return view('users.user.umkm.detail', compact('umkm'));
    }
}
