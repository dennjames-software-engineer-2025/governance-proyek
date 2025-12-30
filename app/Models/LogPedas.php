<?php

namespace App\Models;

use App\Models\DataPemohon;
use App\Models\PengaduanDesa;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class LogPedas extends Model
{
    use HasFactory;

    protected $table = 'log_pedas';

    protected $fillable = [
        'pengaduan_desa_id',
        'data_pemohon_id',
        'nama_pengaduan',
        'nama_pemohon',
        'status',
        'aksi',
        'respon',
        'foto_respon',
        'dokumen_respon',
    ];

    public function dataPemohon() {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }

    public function pengaduanDesa() 
    {
        return $this->belongsTo(PengaduanDesa::class, 'pengaduan_desa_id');
    }
}
