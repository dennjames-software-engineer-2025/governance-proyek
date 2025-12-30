<?php

namespace App\Models;

use App\Models\AktaKematian;
use App\Models\AktaKelahiran;
use App\Models\AktaPerceraian;
use App\Models\AktaPerkawinan;
use Illuminate\Database\Eloquent\Model;
use App\Models\PerubahanAktaKematian;
use App\Models\PerubahanAktaKelahiran;
use App\Models\PerubahanAktaPerceraian;
use App\Models\PerubahanAktaPerkawinan;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataSaksi extends Model
{
    use HasFactory;

    protected $table = 'data_saksi';

    protected $fillable = [
        'nama_lengkap_saksi',
        'no_nik_saksi',
        'kewarganegaraan_saksi',
        'ktp_saksi'
    ];

    public function AktaKelahiran() {
        return $this->belongsTo(AktaKelahiran::class, 'data_saksi_id');
    }

    public function AktaKematian() {
        return $this->belongsTo(AktaKematian::class, 'data_saksi_id');
    }

    public function AktaPerkawinan() {
        return $this->belongsTo(AktaPerkawinan::class, 'data_saksi_id');
    }

    public function AktaPerceraian() {
        return $this->belongsTo(AktaPerceraian::class, 'data_saksi_id');
    }

    public function PerubahanAktaKelahiran() {
        return $this->belongsTo(PerubahanAktaKelahiran::class, 'data_saksi_id');
    }

    public function PerubahanAktaKematian() {
        return $this->belongsTo(PerubahanAktaKematian::class, 'data_saksi_id');
    }

    public function PerubahanAktaPerceraian() {
        return $this->belongsTo(PerubahanAktaPerceraian::class, 'data_saksi_id');
    }

    public function PerubahanAktaPerkawinan() {
        return $this->belongsTo(PerubahanAktaPerkawinan::class, 'data_saksi_id');
    }

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }
}
