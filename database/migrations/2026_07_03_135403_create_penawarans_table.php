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
        Schema::create('penawarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained('pengajuans')->cascadeOnDelete();
            $table->string('nomor_penawaran')->unique();
            $table->date('tanggal_penawaran');
            $table->text('catatan')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->decimal('total_disepakati', 15, 2)->nullable();
            $table->enum('status', ['Menunggu Respon', 'Negosiasi', 'Disepakati', 'Ditolak'])->default('Menunggu Respon');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penawarans');
    }
};
