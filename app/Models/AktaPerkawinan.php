<?php

namespace App\Models;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use App\Models\DataValidasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AktaPerkawinan extends Model
{
    use HasFactory;

    protected $table = 'akta_perkawinan';

    protected $fillable = [
        'data_pemohon_id',
        'data_saksi_id',
        'data_validasi_id',
        'nama_suami',
        'no_ktp_suami',
        'no_kk_suami',
        'nama_istri',
        'no_ktp_istri',
        'no_kk_istri',
        'tanggal_menikah',
        'tempat_menikah',
        'dokumen_pernikahan',
        'ktp_suami',
        'ktp_istri',
        'kk_suami_istri',
    ];


    // relasi dengan table data_pemohon
    public function DataPemohon()
    {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }

    public function DataSaksi()
    {
        return $this->belongsTo(DataSaksi::class, 'data_saksi_id');
    }

    // Relasi ke table Data Validasi
    public function DataValidasi()
    {
        return $this->belongsTo(DataValidasi::class, 'data_validasi_id');
    }

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }
}
