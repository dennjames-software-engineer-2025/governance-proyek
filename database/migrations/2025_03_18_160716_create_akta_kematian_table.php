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
        Schema::create('akta_kematian', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('data_pemohon_id');
            $table->unsignedBigInteger('data_saksi_id');
            $table->unsignedBigInteger('data_validasi_id');
            $table->text('nama_almarhum');
            $table->enum('jenis_kelamin_almarhum', ['Laki-laki', 'Perempuan'])->nullable();
            $table->text('alasan_kematian');
            $table->date('tanggal_kematian');
            $table->string('tempat_kematian');
            $table->string('anak_ke');
            $table->string('nik', 16);
            $table->string('no_kk', 16);
            $table->string('kewarganegaraan');
            $table->string('dokumen_kematian');
            $table->string('kk_almarhum');
            $table->string('ktp_almarhum');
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
        Schema::dropIfExists('akta_kematian');
    }
};
