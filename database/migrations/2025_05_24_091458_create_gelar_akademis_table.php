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
        Schema::create('gelar_akademis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->string('gelar_dokumen');
            $table->string('tingkat_gelar');
            $table->string('nama_gelar_akademis');
            $table->string('nama_perguruan_tinggi');
            $table->string('nomor_tanggal');
            $table->date('tanggal_pengesahan');
            $table->string('nama_pejabat_pengesahan');
            $table->string('gelar_yang_dikeluarkan');
            $table->string('dokumen_gelar_akademis');
            $table->timestamps();

            //Foreign Key ke table Data Pemohon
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
        Schema::dropIfExists('gelar_akademis');
    }
};
