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
        Schema::table('umkms', function (Blueprint $table) {
            $table->string('metode_pembayaran')->nullable()->after('nama_umkm');
            $table->string('nama_bank')->nullable()->after('metode_pembayaran');
            $table->string('nomor_rekening')->nullable()->after('nama_bank');
            $table->string('atas_nama_rekening')->nullable()->after('nomor_rekening');
            $table->string('foto_qris')->nullable()->after('atas_nama_rekening');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('umkms', function (Blueprint $table) {
            $table->dropColumn([
                'metode_pembayaran',
                'nama_bank',
                'nomor_rekening',
                'atas_nama_rekening',
                'foto_qris',
            ]);
        });
    }
};
