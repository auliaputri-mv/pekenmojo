<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    protected $table = 'umkms';

    protected $fillable = [
        'nama_umkm',
        'slug',
        'nama_pemilik',
        'foto_profil',
        'cerita',
        'lokasi',
        'no_hp',
        'jam_operasional',
        'maps_url',
        'status',
        'kecamatan',

        // Informasi pembayaran toko
        'metode_pembayaran',
        'nama_bank',
        'nomor_rekening',
        'atas_nama_rekening',
        'foto_qris',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function produk()
    {
        return $this->hasMany(Produk::class, 'umkm_id');
    }

}
