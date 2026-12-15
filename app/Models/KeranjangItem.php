<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KeranjangItem extends Model
{
    protected $fillable = [
        'keranjang_id',
        'produk_id',
        'produk_varian_id',
        'jumlah',
    ];

    public function keranjang(): BelongsTo
    {
        return $this->belongsTo(Keranjang::class);
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    public function varian(): BelongsTo
    {
        return $this->belongsTo(
            ProdukVarian::class,
            'produk_varian_id'
        );
    }
}