<?php

namespace App\Models;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Legalisir extends Model
{
    use HasFactory;

    protected $table = 'legalisir';

    protected $fillable = [
        'data_pemohon_id',
        'data_validasi_id',
        'tipe_dokumen_legalisir',
        'dokumen_kependudukan_legalisir',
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

    // Relasi ke table Data Validasi
    public function DataValidasi()
    {
        return $this->belongsTo(DataValidasi::class, 'data_validasi_id');
    }
}
