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
        // 1. TABEL KATEGORIS
        Schema::table('kategoris', function (Blueprint $table) {
            $table->string('nama_kategori')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->boolean('status')->default(true);
        });

        // 2. TABEL SUBKATEGORIS
        Schema::table('subkategoris', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->constrained('kategoris')
                ->cascadeOnDelete();

            $table->string('nama_subkategori')->nullable();
            $table->string('slug')->nullable();
            $table->text('deskripsi')->nullable();
            $table->boolean('status')->default(true);

            $table->unique(['kategori_id', 'slug']);
        });

        // 3. TABEL UMKMS
        Schema::table('umkms', function (Blueprint $table) {
            $table->string('nama_umkm')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('nama_pemilik')->nullable();
            $table->string('foto_profil')->nullable();
            $table->longText('cerita')->nullable();
            $table->text('lokasi')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('jam_operasional')->nullable();
            $table->string('maps_url')->nullable();
            $table->boolean('status')->default(true);
        });

        // 4. TABEL PRODUKS
        Schema::table('produks', function (Blueprint $table) {
            $table->foreignId('umkm_id')
                ->nullable()
                ->constrained('umkms')
                ->cascadeOnDelete();

            $table->foreignId('subkategori_id')
                ->nullable()
                ->constrained('subkategoris')
                ->cascadeOnDelete();

            $table->string('nama_produk')->nullable();
            $table->string('slug')->nullable()->unique();
            $table->string('foto_produk')->nullable();
            $table->decimal('harga', 12, 2)->default(0);
            $table->text('deskripsi')->nullable();
            $table->text('keunggulan')->nullable();
            $table->string('pengerjaan')->nullable();
            $table->boolean('status')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('produks', function (Blueprint $table) {
            $table->dropForeign(['umkm_id']);
            $table->dropForeign(['subkategori_id']);
            $table->dropUnique(['slug']);

            $table->dropColumn([
                'umkm_id', 'subkategori_id', 'nama_produk',
                'slug', 'foto_produk', 'harga', 'deskripsi',
                'keunggulan', 'pengerjaan', 'status'
            ]);
        });

        Schema::table('umkms', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->dropColumn([
                'nama_umkm', 'slug', 'nama_pemilik',
                'foto_profil', 'cerita', 'lokasi',
                'no_hp', 'jam_operasional', 'maps_url', 'status'
            ]);
        });

        Schema::table('subkategoris', function (Blueprint $table) {
            $table->dropUnique(['kategori_id', 'slug']);
            $table->dropForeign(['kategori_id']);

            $table->dropColumn([
                'kategori_id', 'nama_subkategori',
                'slug', 'deskripsi', 'status'
            ]);
        });

        Schema::table('kategoris', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->dropColumn([
                'nama_kategori', 'slug',
                'deskripsi', 'foto', 'status'
            ]);
        });
    
    }
};
