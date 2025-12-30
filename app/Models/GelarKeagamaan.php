<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GelarKeagamaan extends Model
{
    use HasFactory;

    protected $table = 'gelar_keagamaans';

    protected $fillable = [
        'data_pemohon_id',
        'gelar_keagamaan',
        'nama_lengkap_gelar_keagamaan',
        'dokumen_gelar_keagamaan',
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
