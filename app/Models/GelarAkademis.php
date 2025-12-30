<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GelarAkademis extends Model
{
    use HasFactory;

    protected $table = 'gelar_akademis'; 

    protected $fillable = [
        'user_id',
        'data_pemohon_id',
        'gelar_dokumen',
        'tingkat_gelar',
        'nama_gelar_akademis',
        'nama_perguruan_tinggi',
        'nomor_tanggal',
        'tanggal_pengesahan',
        'nama_pejabat_pengesahan',
        'gelar_yang_dikeluarkan',
        'dokumen_gelar_akademis',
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
