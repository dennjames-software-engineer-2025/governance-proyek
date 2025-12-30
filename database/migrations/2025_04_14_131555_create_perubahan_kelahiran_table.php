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
        Schema::create('perubahan_kelahiran', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->unsignedBigInteger('data_saksi_id');
            $table->unsignedBigInteger('data_validasi_id');
            $table->text('alasan_perubahan');
            $table->string('kartu_keluarga');
            $table->string('ktp_asli');
            $table->string('ijazah');
            $table->string('akta_kelahiran');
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
        Schema::dropIfExists('perubahan_kelahiran');
    }
};
