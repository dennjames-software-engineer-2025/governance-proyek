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
        Schema::create('data_orang_tua_kandungs', function (Blueprint $table) {
            $table->id();
            $table->string('nik_ibu_kandung');
            $table->string('nama_lengkap_ibu_kandung');
            $table->string('tanggal_lahir_ibu_kandung');
            $table->string('tempat_lahir_ibu_kandung');
            $table->string('kewarganegaraan_ibu_kandung');
            $table->string('nik_ayah_kandung');
            $table->string('nama_lengkap_ayah_kandung');
            $table->string('tanggal_lahir_ayah_kandung');
            $table->string('tempat_lahir_ayah_kandung');
            $table->string('kewarganegaraan_ayah_kandung');
            $table->string('nomor_akta_perkawinan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_orang_tua_kandungs');
    }
};
