<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'produk_id',
        'nama_penerima',
        'no_hp',
        'alamat',
        'catatan',
        'variasi_produk',
        'jumlah',
        'harga',
        'ongkir',
        'biaya_layanan',
        'total_harga',
        'metode_pengiriman',
        'metode_pembayaran',
        'status',
        'status_pembayaran',
        'bukti_pembayaran',
    ];

    // RELASI USER

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // RELASI DETAIL PESANAN

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    // RELASI PRODUK UTAMA
    // Untuk kompatibilitas transaksi lama.

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }

    // RELASI ULASAN

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class);
    }
}