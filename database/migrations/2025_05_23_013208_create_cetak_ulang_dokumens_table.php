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
        Schema::create('cetak_ulang_dokumens', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->enum('dokumen_cetak_ulang', [
                'Akta Kelahiran', 
                'Akta Kematian', 
                'Akta Perceraian', 
                'Akta Perkawinan', 
                'Kartu Tanda Penduduk',
                'Kartu Keluarga', 
            ]);
            $table->timestamps();

            // FK Data Pemohon
            $table->foreign('data_pemohon_id')
            ->references('id')
            ->on('data_pemohon')
            ->onDelete('cascade');
            // End FK Data Pemohon
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cetak_ulang_dokumens');
    }
};
