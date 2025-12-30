<?php

namespace App\Models;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use App\Models\DataValidasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AktaPerceraian extends Model
{
    use HasFactory;

    protected $table = 'akta_perceraian';

    protected $fillable = [
        'data_pemohon_id',
        'data_saksi_id',
        'data_validasi_id',
        'nama_suami',
        'nama_istri',
        'alasan_bercerai',
        'tanggal_perceraian',
        'dokumen_penetapan',
        'kk_suami_istri',
        'akta_pernikahan',
        'ktp_suami',
        'ktp_istri',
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
