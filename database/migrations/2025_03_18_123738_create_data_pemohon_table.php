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
        Schema::create('data_pemohon', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('nama_lengkap_pemohon');
            $table->enum('jenis_kelamin_pemohon', ['Laki-laki', 'Perempuan']);
            $table->string('no_kk_pemohon');
            $table->string('nik_pemohon');
            $table->string('no_telepon_pemohon');
            $table->string('kewarganegaraan_pemohon');
            $table->string('provinsi');
            $table->string('kabupaten');
            $table->string('kecamatan');
            $table->string('asal_desa_pemohon');
            $table->string('tanda_tangan_digital')->nullable();
            $table->string('foto_selfie')->nullable();
            $table->string('ktp_pemohon');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_pemohon');
    }
};
