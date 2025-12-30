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
        Schema::create('akta_kelahiran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->unsignedBigInteger('data_saksi_id');
            $table->unsignedBigInteger('data_validasi_id');
            $table->string('nama_lengkap');
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('nama_ayah');
            $table->string('nama_ibu');
            $table->integer('anak_ke');
            $table->string('nik', 16);
            $table->string('no_kk', 16);
            $table->string('kewarganegaraan');
            $table->string('dokumen_kelahiran');
            $table->string('kartu_keluarga_kelahiran');
            $table->timestamps();

            //Foreign Key ke table Data Pemohon
            $table->foreign('data_pemohon_id')
            ->references('id')
            ->on('data_pemohon')
            ->onDelete('cascade');

            // FK Data Saksi
            $table->foreign('data_saksi_id')
            ->references('id')
            ->on('data_saksi')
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
        Schema::dropIfExists('akta_kelahiran');
    }
};
