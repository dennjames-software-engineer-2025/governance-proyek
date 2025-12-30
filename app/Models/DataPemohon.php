<?php

namespace App\Models;

use App\Models\AktaKematian;
use App\Models\AktaKelahiran;
use App\Models\AktaPerceraian;
use App\Models\AktaPerkawinan;
use App\Models\CetakUlangDokumen;
use App\Models\PecahKartuKeluarga;
use App\Models\PerubahanAktaKematian;
use App\Models\PerubahanAktaKelahiran;
use App\Models\PerubahanAktaPerceraian;
use App\Models\PerubahanAktaPerkawinan;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DataPemohon extends Model
{
    use HasFactory;

    protected $table = 'data_pemohon';

    protected $fillable = [
        'user_id',
        'nama_lengkap_pemohon',
        'jenis_kelamin_pemohon',
        'no_kk_pemohon',
        'nik_pemohon',
        'no_telepon_pemohon',
        'kewarganegaraan_pemohon',
        'provinsi',
        'kabupaten',
        'kecamatan',
        'asal_desa_pemohon',
        'tanda_tangan_digital',
        'foto_selfie',
        'ktp_pemohon',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function AktaKelahiran()
    {
        return $this->hasMany(AktaKelahiran::class, 'data_pemohon_id');
    }

    public function AktaKematian()
    {
        return $this->hasMany(AktaKematian::class, 'data_pemohon_id');
    }

    public function AktaPerkawinan()
    {
        return $this->hasMany(AktaPerkawinan::class, 'data_pemohon_id');
    }

    public function AktaPerceraian()
    {
        return $this->hasMany(AktaPerceraian::class, 'data_pemohon_id');
    }

    public function PerubahanAktaKelahiran()
    {
        return $this->hasMany(PerubahanAktaKelahiran::class, 'data_pemohon_id');
    }

    public function PerubahanAktaKematian()
    {
        return $this->hasMany(PerubahanAktaKematian::class, 'data_pemohon_id');
    }

    public function PerubahanAktaPerceraian()
    {
        return $this->hasMany(PerubahanAktaPerceraian::class, 'data_pemohon_id');
    }

    public function PerubahanAktaPerkawinan()
    {
        return $this->hasMany(PerubahanAktaPerkawinan::class, 'data_pemohon_id');
    }

    public function PecahKartuKeluarga()
    {
        return $this->hasMany(PecahKartuKeluarga::class, 'data_pemohon_id');
    }

    public function CetakUlangDokumen()
    {
        return $this->hasMany(CetakUlangDokumen::class, 'data_pemohon_id');
    }

    // Morph Relasi ke LogSisduk
    public function logSisduk()
    {
        return $this->morphMany(LogSisduk::class, 'documentable');
    }

    public function pengaduanDesa()
    {
        return $this->hasMany(PengaduanDesa::class, 'data_pemohon_id');
    }
}
