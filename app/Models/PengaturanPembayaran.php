<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPembayaran extends Model
{
    protected $table = 'pengaturan_pembayaran';

    protected $fillable = [
        'nama_pemilik',
        'foto_qris',
    ];
}
