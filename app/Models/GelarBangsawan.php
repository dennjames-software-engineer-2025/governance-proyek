<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GelarBangsawan extends Model
{
    use HasFactory;

    protected $table = 'gelar_bangsawans';

    protected $fillable = [
        'data_pemohon_id',
        'gelar_bangsawan',
        'nama_lengkap_gelar_bangsawan',
        'dokumen_gelar_bangsawan',
    ];

    // relasi dengan table data_pemohon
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
