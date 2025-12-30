<?php

namespace App\Models;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use App\Models\DataValidasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AktaKematian extends Model
{
    use HasFactory;

    protected $table = 'akta_kematian';

    protected $fillable = [
        'data_pemohon_id',
        'data_saksi_id',
        'data_validasi_id',
        'nama_almarhum',
        'jenis_kelamin_almarhum',
        'alasan_kematian',
        'tanggal_kematian',
        'tempat_kematian',
        'anak_ke',
        'nik',
        'no_kk',
        'kewarganegaraan',
        'dokumen_kematian',
        'kk_almarhum',
        'ktp_almarhum',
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
