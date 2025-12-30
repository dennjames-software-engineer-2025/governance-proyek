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
        Schema::create('data_pengangkatan_anaks', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');

            // Data Anak Angkat
            $table->string('nik_anak');
            $table->string('nama_lengkap_anak');
            $table->string('tempat_lahir_anak');
            $table->string('tanggal_lahir_anak');
            $table->string('jenis_kelamin_anak');
            $table->string('nomor_akta_kelahiran');
            $table->string('tanggal_terbit');
            $table->string('kota_terbit');
            $table->string('akta_kelahiran_anak');
            // End Data Anak Angkat

            // Data Orang Tua Kandung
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
            $table->string('nomor_akta_perkawinan_kandung');
            $table->string('akta_perkawinan_kandung');
            // End Data Orang Tua Kandung

            // Data Orang Tua Angkat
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
            $table->string('nomor_akta_perkawinan_angkat');
            $table->string('akta_perkawinan_angkat');
            // End Data Orang Tua Angkat
            $table->timestamps();

            // Foreign Key ke table Data Pemohon
            $table->foreign('data_pemohon_id')
            ->references('id')
            ->on('data_pemohon')
            ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pengangkatan_anaks');
    }
};
