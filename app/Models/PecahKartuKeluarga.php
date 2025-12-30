<?php

namespace App\Models;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PecahKartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'pecah_kartu_keluargas';

    protected $fillable = [
        'data_pemohon_id',
        'data_saksi_id',

        'nik_anggota_keluarga_satu',
        'nama_lengkap_satu',
        'status_hubungan_satu',

        'nik_anggota_keluarga_dua',
        'nama_lengkap_dua',
        'status_hubungan_dua',
        
        'nik_anggota_keluarga_tiga',
        'nama_lengkap_tiga',
        'status_hubungan_tiga',
    ];

    // relasi dengan table data_pemohon
    public function DataPemohon() {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }

    // Relasi Data Saksi
    public function DataSaksi()
    {
        return $this->belongsTo(DataSaksi::class, 'data_saksi_id');
    } 
}
