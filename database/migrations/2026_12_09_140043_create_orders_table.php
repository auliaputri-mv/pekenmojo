<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            // Relasi pembeli dan produk
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('produk_id')
                ->constrained('produks')
                ->restrictOnDelete();

            // Data penerima
            $table->string('nama_penerima', 100);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->text('catatan')->nullable();

            // Detail produk
            $table->string('variasi_produk')->nullable();
            $table->unsignedInteger('jumlah');

            // Rincian harga
            $table->decimal('harga', 12, 2);
            $table->decimal('ongkir', 12, 2)->default(0);
            $table->decimal('biaya_layanan', 12, 2)->default(0);
            $table->decimal('total_harga', 12, 2);

            // Pengiriman dan pembayaran
            $table->string('metode_pengiriman', 50);
            $table->string('metode_pembayaran', 50);

            // Status pesanan
            $table->string('status', 50)
                ->default('menunggu_pembayaran');

            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
