<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FavoritProduk extends Model
{
    protected $table = 'favorit_produk';

    protected $fillable = [
        'user_id',
        'produk_id',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}