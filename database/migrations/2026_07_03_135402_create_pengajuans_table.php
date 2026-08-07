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
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('layanan_id')->constrained('layanans');
            $table->text('deskripsi_kebutuhan');
            $table->string('alamat_lokasi');
            $table->date('tanggal_pengajuan');
            $table->string('no_hp');
            $table->string('lampiran')->nullable();
            $table->enum('status', ['Menunggu Konfirmasi', 'Diproses', 'Selesai', 'Ditolak'])->default('Menunggu Konfirmasi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};
