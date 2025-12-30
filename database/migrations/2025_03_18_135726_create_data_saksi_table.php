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
        Schema::create('data_saksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap_saksi');
            $table->string('no_nik_saksi', 16)->nullable();
            $table->string('kewarganegaraan_saksi');
            $table->string('ktp_saksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_saksi');
    }
};
