<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Umkm;

class UmkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Umkm::updateOrCreate(
            ['slug' => 'onde-onde-bu-asih'],
            [
                'nama_umkm' => 'Onde-Onde Bu Asih',
                'nama_pemilik' => 'Bu Asih',
                'foto_profil' => null,
                'cerita' => 'Usaha kuliner tradisional Mojokerto yang menyediakan onde-onde dengan cita rasa khas dan bahan berkualitas.',
                'lokasi' => 'Trowulan, Kabupaten Mojokerto',
                'kecamatan' => 'Trowulan',
                'no_hp' => '081234567890',
                'jam_operasional' => '08.00 - 17.00 WIB',
                'maps_url' => null,
                'status' => true,
            ]
        );
    }
    
}
