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
        Schema::create('akta_perkawinan', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->unsignedBigInteger('data_saksi_id');
            $table->unsignedBigInteger('data_validasi_id');
            $table->text('nama_suami');
            $table->string('no_ktp_suami');
            $table->string('no_kk_suami');
            $table->text('nama_istri');
            $table->string('no_ktp_istri');
            $table->string('no_kk_istri');
            $table->date('tanggal_menikah');
            $table->string('tempat_menikah');
            $table->string('dokumen_pernikahan');
            $table->string('ktp_suami');
            $table->string('ktp_istri');
            $table->string('kk_suami_istri');
            $table->timestamps();

            $table->foreign('data_pemohon_id')
            ->references('id')
            ->on('data_pemohon')
            ->onDelete('cascade');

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
        Schema::dropIfExists('akta_perkawinan');
    }
};
