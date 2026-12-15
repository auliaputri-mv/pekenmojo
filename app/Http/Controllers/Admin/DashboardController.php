<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Produk;
use App\Models\Umkm;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Produk::count();

        $totalUmkm = Umkm::count();

        $totalKategori = Kategori::count();

        $totalUser = User::where('role', 'user')->count();

        $produkTerbaru = Produk::latest()
            ->take(5)
            ->get();

        return view('admins.dashboard.index', compact(
            'totalProduk',
            'totalUmkm',
            'totalKategori',
            'totalUser',
            'produkTerbaru'
        ));
    }
}
