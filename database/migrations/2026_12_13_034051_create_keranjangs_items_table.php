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
        Schema::create('keranjang_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('keranjang_id')
                ->constrained('keranjangs')
                ->cascadeOnDelete();

            $table->foreignId('produk_id')
                ->constrained('produks')
                ->cascadeOnDelete();

            $table->foreignId('produk_varian_id')
                ->constrained('produk_varian')
                ->restrictOnDelete();

            $table->unsignedInteger('jumlah')->default(1);

            $table->timestamps();

            $table->unique([
                'keranjang_id',
                'produk_varian_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjangs_items');
    }
};
