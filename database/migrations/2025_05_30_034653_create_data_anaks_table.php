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
        Schema::create('data_anaks', function (Blueprint $table) {
            $table->id();
            $table->string('nik_anak');
            $table->string('nama_lengkap_anak');
            $table->string('tempat_lahir_anak');
            $table->string('tanggal_lahir_anak');
            $table->string('jenis_kelamin_anak');
            $table->string('nomor_akta_kelahiran');
            $table->string('tanggal_terbit');
            $table->string('kota_terbit');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_anaks');
    }
};
