<?php

namespace App\Models;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use App\Models\DataValidasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PerubahanAktaPerkawinan extends Model
{
    use HasFactory;

    protected $table = 'perubahan_perkawinan';

    protected $fillable = [
        'data_pemohon_id',
        'data_saksi_id',
        'data_validasi_id',
        'ktp_suami',
        'ktp_istri',
        'kartu_keluarga_pasutri',
        'penetapan_pengadilan_perkawinan',
        'akta_perkawinan',
        'alasan_perubahan',
    ];

    // Relasi ke Models Data Pemohon
    public function DataPemohon() {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }
    // End 

    // Relasi ke Models Data Saksi
    public function DataSaksi()
    {
        return $this->belongsTo(DataSaksi::class, 'data_saksi_id');
    }
    // End 

    // Relasi ke table Data Validasi
    public function DataValidasi()
    {
        return $this->belongsTo(DataValidasi::class, 'data_validasi_id');
    }
    // End

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }
}
