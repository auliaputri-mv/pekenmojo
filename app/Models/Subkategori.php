<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subkategori extends Model
{
    protected $table = 'subkategoris';

    protected $fillable = [
        'kategori_id',
        'nama_subkategori',
        'slug',
        'deskripsi',
        'status',
    ];
     protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    // Relasi ke kategori
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Relasi ke produk
    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class, 'subkategori_id');
    }
}