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
        Schema::create('pecah_kartu_keluargas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->unsignedBigInteger('data_saksi_id'); 
            $table->string('nik_anggota_keluarga_satu')->nullable();
            $table->string('nama_lengkap_satu')->nullable();
            $table->string('status_hubungan_satu')->nullable();
            $table->string('nik_anggota_keluarga_dua')->nullable();
            $table->string('nama_lengkap_dua')->nullable();
            $table->string('status_hubungan_dua')->nullable();
            $table->string('nik_anggota_keluarga_tiga')->nullable();
            $table->string('nama_lengkap_tiga')->nullable();
            $table->string('status_hubungan_tiga')->nullable();
            $table->timestamps();

            //Foreign Key ke table Data Pemohon
            $table->foreign('data_pemohon_id')
            ->references('id')
            ->on('data_pemohon')
            ->onDelete('cascade');

            // FK ke tabel Data Saksi
            $table->foreign('data_saksi_id')
            ->references('id')
            ->on('data_saksi')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pecah_kartu_keluargas');
    }
};
