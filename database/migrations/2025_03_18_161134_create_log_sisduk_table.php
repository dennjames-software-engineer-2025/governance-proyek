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
        Schema::create('log_sisduk', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('documentable_id')->nullable();
            $table->string('documentable_type')->nullable();
            $table->string('nama_permohonan');
            $table->string('nama_pemohon');
            $table->enum('status', ['Proses', 'Selesai', 'Ditolak'])->default('Proses');
            $table->string('aksi')->nullable();
            $table->text('respon')->nullable();
            $table->text('respon_dokumen')->nullable();
            $table->timestamp('respon_at')->nullable(); 
            $table->timestamps(); 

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
        Schema::dropIfExists('log_sisduk');
    }
};
