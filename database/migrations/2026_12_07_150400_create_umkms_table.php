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
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->string('nama_umkm');
            $table->string('slug')->unique();
            $table->string('nama_pemilik')->nullable();
            $table->string('foto_profil')->nullable();

            $table->longText('cerita')->nullable();
            
            $table->text('lokasi')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('jam_operasional')->nullable();
            $table->string('maps_url')->nullable();

            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
