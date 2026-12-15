<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'slug',
        'deskripsi',
        'foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function produks()
{
    return $this->hasMany(Produk::class, 'kategori_id');
}

    public function subkategoris()
    {
        return $this->hasMany(Subkategori::class, 'kategori_id');
    }
}