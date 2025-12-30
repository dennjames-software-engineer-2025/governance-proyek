<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaduanDesa extends Model
{
    use HasFactory;

    protected $table = 'pengaduan_desa';

    protected $fillable = [
        'data_pemohon_id',
        'judul_pengaduan',
        'isi_pengaduan',
        'foto_pengaduan',
        'dokumen_pengaduan',
    ];

    protected $dates = [
        'created_at',
        'updated_at'
    ];

    // Relasi dengan table data_pemohon
    public function dataPemohon()
    {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }

    // Relasi dengan table log_pedas
    public function logPedas()
    {
        return $this->hasMany(LogPedas::class, 'pengaduan_desa_id');
    }

    // Accessor untuk mendapatkan URL foto pengaduan
    public function getFotoPengaduanUrlAttribute()
    {
        return $this->foto_pengaduan ? asset('storage/' . $this->foto_pengaduan) : null;
    }

    // Accessor untuk mendapatkan URL dokumen pengaduan  
    public function getDokumenPengaduanUrlAttribute()
    {
        return $this->dokumen_pengaduan ? asset('storage/' . $this->dokumen_pengaduan) : null;
    }
}
