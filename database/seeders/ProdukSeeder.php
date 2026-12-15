<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Subkategori;
use App\Models\Umkm;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = Kategori::updateOrCreate(
            ['slug' => 'kuliner'],
            [
                'nama_kategori' => 'Kuliner',
                'deskripsi' => 'Kuliner khas Mojokerto',
                'status' => true,
            ]
        );
        // Kategori Kerajinan
        Kategori::updateOrCreate(
            ['slug' => 'kerajinan'],
            [
                'nama_kategori' => 'Kerajinan',
                'deskripsi' => 'Produk kerajinan khas Mojokerto',
                'status' => true,
            ]
        );

        // Kategori Pertanian
        Kategori::updateOrCreate(
            ['slug' => 'pertanian'],
            [
                'nama_kategori' => 'Pertanian',
                'deskripsi' => 'Produk hasil pertanian Mojokerto',
                'status' => true,
            ]
        );

        $subkategori = Subkategori::updateOrCreate(
            ['kategori_id' => $kategori->id, 'slug' => 'jajanan-tradisional'],
            [
                'nama_subkategori' => 'Jajanan Tradisional',
                'deskripsi' => 'Jajanan tradisional khas Mojokerto',
                'status' => true,
            ]
        );

        $umkm = Umkm::where('slug', 'onde-onde-bu-asih')->first();

        if ($umkm) {
            Produk::updateOrCreate(
                ['slug' => 'onde-onde-khas-mojokerto'],
                [
                    'umkm_id' => $umkm->id,
                    'subkategori_id' => $subkategori->id,
                    'nama_produk' => 'Onde-Onde Khas Mojokerto',
                    'foto_produk' => null,
                    'harga' => 15000,
                    'deskripsi' => 'Onde-onde khas Mojokerto dengan isian kacang hijau lembut dan balutan wijen yang renyah.',
                    'keunggulan' => 'Dibuat fresh setiap hari menggunakan bahan pilihan.',
                    'pengerjaan' => 'Dibuat secara tradisional',
                    'status' => true,
                ]
            );
        }
    }
}
