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
        Schema::create('gelar_bangsawans', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->string('gelar_bangsawan');
            $table->string('nama_lengkap_gelar_bangsawan');
            $table->string('dokumen_gelar_bangsawan');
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
        Schema::dropIfExists('gelar_bangsawans');
    }
};
