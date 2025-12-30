<?php

namespace App\Models;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengajuanKtpElektronik extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_ktp_elektroniks';

    protected $fillable = [
        'data_pemohon_id',
        'dokumen_kartu_keluarga',
    ];

    // Relasi ke Models Data Pemohon
    public function DataPemohon()
    {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }
    // End

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }
    // End 
}
