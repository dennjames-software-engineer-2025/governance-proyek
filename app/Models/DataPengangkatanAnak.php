<?php

namespace App\Models;

use App\Models\DataPemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataPengangkatanAnak extends Model
{
    use HasFactory;

    protected $table = 'data_pengangkatan_anaks';

    protected $fillable = [
        'data_pemohon_id',
        // Data Anak Angkat
        'nik_anak',
        'nama_lengkap_anak',
        'tempat_lahir_anak',
        'tanggal_lahir_anak',
        'jenis_kelamin_anak',
        'nomor_akta_kelahiran',
        'tanggal_terbit',
        'kota_terbit',
        'akta_kelahiran_anak',
        // Data Anak Angkat

        // Data Orang Tua Kandung
        'nik_ibu_kandung',
        'nama_lengkap_ibu_kandung',
        'tanggal_lahir_ibu_kandung',
        'tempat_lahir_ibu_kandung',
        'kewarganegaraan_ibu_kandung',
        'nik_ayah_kandung',
        'nama_lengkap_ayah_kandung',
        'tanggal_lahir_ayah_kandung',
        'tempat_lahir_ayah_kandung',
        'kewarganegaraan_ayah_kandung',
        'nomor_akta_perkawinan_kandung',
        'akta_perkawinan_kandung',
        // End Data Orang Tua Kandung

        // Data Orang Tua Angkat
        'nik_ibu_angkat',
        'nama_lengkap_ibu_angkat',
        'tanggal_lahir_ibu_angkat',
        'tempat_lahir_ibu_angkat',
        'kewarganegaraan_ibu_angkat',
        'nik_ayah_angkat',
        'nama_lengkap_ayah_angkat',
        'tanggal_lahir_ayah_angkat',
        'tempat_lahir_ayah_angkat',
        'kewarganegaraan_ayah_angkat',
        'nomor_akta_perkawinan_angkat',
        'akta_perkawinan_angkat',
        // End Data Orang Tua Angkat
    ];

    // Relasi ke Models Data Anak
    public function DataPemohon()
    {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }
}
