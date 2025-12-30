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
        Schema::create('legalisir', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->unsignedBigInteger('data_validasi_id');
            $table->enum('tipe_dokumen_legalisir', [
                'Akta Kelahiran', 
                'Akta Kematian', 
                'Akta Perceraian', 
                'Akta Perkawinan', 
                'Kartu Keluarga', 
                'Kartu Tanda Penduduk'
            ]);
            $table->string('dokumen_kependudukan_legalisir');
            $table->timestamps();

            //Foreign Key ke table Data Pemohon
            $table->foreign('data_pemohon_id')
            ->references('id')
            ->on('data_pemohon')
            ->onDelete('cascade');

            // FK Data Validasi
            $table->foreign('data_validasi_id')
            ->references('id')
            ->on('data_validasi')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legalisir');
    }
};
