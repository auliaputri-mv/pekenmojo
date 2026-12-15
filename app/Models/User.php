<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Order;
use App\Models\Favorit;
use App\Models\Keranjang;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'name',
    'email',
    'password',
    'google_id',
    'email_verified_at',
    'no_hp',
    'alamat',
    'foto',
    'role',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke pesanan
public function orders(): HasMany
{
    return $this->hasMany(Order::class);
}


// Relasi ke keranjang
public function keranjang(): HasOne
{
    return $this->hasOne(Keranjang::class);
}
// Relasi user dengan ulasan produk
public function ulasans()
{
    return $this->hasMany(Ulasan::class);
}

public function favoritProduk()
{
    return $this->belongsToMany(
        Produk::class,
        'favorit_produk',
        'user_id',
        'produk_id'
    )->withTimestamps();
}
}
