<?php

namespace App\Models;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CetakUlangDokumen extends Model
{
    use HasFactory;

    protected $table = 'cetak_ulang_dokumens';

    protected $fillable = [
        'data_pemohon_id',
        'dokumen_cetak_ulang',
    ];

    // Relasi ke Tabel Data Pemohon
    public function DataPemohon()
    {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }
    // End Relasi ke Tabel Data Pemohon

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }
}
