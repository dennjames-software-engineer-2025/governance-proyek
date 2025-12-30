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
        Schema::create('pengaduan_desa', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger  ('data_pemohon_id');
            $table->string              ('judul_pengaduan');
            $table->text                ('isi_pengaduan');
            $table->string              ('foto_pengaduan')->nullable();
            $table->string              ('dokumen_pengaduan')->nullable();
            $table->timestamps();

            //Foreign Key ke table Data Pemohon
            $table  ->foreign('data_pemohon_id')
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
        Schema::dropIfExists('pengaduan_desa');
    }
};
