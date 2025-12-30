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
        Schema::create('data_orang_tua_angkats', function (Blueprint $table) {
            $table->id();
            $table->string('nik_ibu_angkat');
            $table->string('nama_lengkap_ibu_angkat');
            $table->string('tanggal_lahir_ibu_angkat');
            $table->string('tempat_lahir_ibu_angkat');
            $table->string('kewarganegaraan_ibu_angkat');
            $table->string('nik_ayah_angkat');
            $table->string('nama_lengkap_ayah_angkat');
            $table->string('tanggal_lahir_ayah_angkat');
            $table->string('tempat_lahir_ayah_angkat');
            $table->string('kewarganegaraan_ayah_angkat');
            $table->string('nomor_akta_perkawinan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_orang_tua_angkats');
    }
};
