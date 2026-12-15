<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alat_musiks', function (Blueprint $table) {
            $table->id();

            // ID Alat yang ditampilkan kepada pengguna
            $table->string('kode_alat', 30)->unique();

            // Kolom wajib sesuai ketentuan UAS
            $table->string('gambar');
            $table->string('nama_alat');
            $table->string('jenis');
            $table->string('kondisi');
            $table->string('status');
            $table->string('merk');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alat_musiks');
    }
};
