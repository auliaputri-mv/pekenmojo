<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Kategori;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
    'umkm_id',
    'subkategori_id',
    'nama_produk',
    'slug',
    'deskripsi',
    'keunggulan',
    'pengerjaan',
    'status',
    'is_unggulan',
    'urutan_unggulan',
];

protected $casts = [
    'status' => 'boolean',
    'is_unggulan' => 'boolean',
    'urutan_unggulan' => 'integer',
];

    // Relasi produk dengan UMKM
    public function umkm(): BelongsTo
    {
        return $this->belongsTo(Umkm::class, 'umkm_id');
    }

    // Relasi produk dengan subkategori
    public function subkategori(): BelongsTo
    {
        return $this->belongsTo(Subkategori::class, 'subkategori_id');
    }

    public function kategori()
{
    return $this->belongsTo(Kategori::class, 'kategori_id');
}

    // Relasi produk dengan banyak foto
    public function fotos(): HasMany
    {
        return $this->hasMany(ProdukFoto::class, 'produk_id');
    }

    // Relasi produk dengan banyak varian
    public function varian(): HasMany
    {
        return $this->hasMany(ProdukVarian::class, 'produk_id');
    }
    // Relasi produk dengan ulasan
public function ulasans()
{
    return $this->hasMany(Ulasan::class);
}
    public function favoritOlehUser()
{
    return $this->belongsToMany(
        User::class,
        'favorit_produk',
        'produk_id',
        'user_id'
    )->withTimestamps();
}
}
