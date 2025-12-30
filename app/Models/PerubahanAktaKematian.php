<?php

namespace App\Models;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use App\Models\DataValidasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PerubahanAktaKematian extends Model
{
    use HasFactory;

    protected $table = 'perubahan_kematian';

    protected $fillable = [
        'data_pemohon_id',
        'data_saksi_id',
        'data_validasi_id',
        'alasan_perubahan',
        'kartu_keluarga_almarhum',
        'akta_kematian_almarhum',
        'ktp_almarhum',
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
