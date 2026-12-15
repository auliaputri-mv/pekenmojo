<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            // Hapus foreign key order_id terlebih dahulu
            $table->dropForeign(['order_id']);

            // Hapus unique lama
            $table->dropUnique('ulasans_order_id_unique');

            // Buat unique gabungan order_id dan produk_id
            $table->unique(
                ['order_id', 'produk_id'],
                'ulasans_order_produk_unique'
            );

            // Pasang kembali foreign key
            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('ulasans', function (Blueprint $table) {
            $table->dropForeign(['order_id']);

            $table->dropUnique('ulasans_order_produk_unique');

            $table->unique('order_id', 'ulasans_order_id_unique');

            $table->foreign('order_id')
                ->references('id')
                ->on('orders')
                ->cascadeOnDelete();
        });
    }
};