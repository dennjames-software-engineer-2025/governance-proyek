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
        Schema::create('log_pedas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id')->nullable();
            $table->unsignedBigInteger('pengaduan_desa_id')->nullable();
            $table->string('nama_pengaduan');
            $table->string('nama_pemohon');
            $table->enum('status', ['Proses', 'Selesai'])->default('Proses');
            $table->string('aksi')->nullable();
            $table->text('respon')->nullable();
            $table->string('foto_respon')->nullable();
            $table->string('dokumen_respon')->nullable();
            $table->timestamps();

            $table->foreign('data_pemohon_id')
                ->references('id')
                ->on('data_pemohon')
                ->onDelete('cascade');

            $table->foreign('pengaduan_desa_id')
                ->references('id')
                ->on('pengaduan_desa')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_pedas');
    }
};
