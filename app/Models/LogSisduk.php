<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth;

class LogSisduk extends Model
{
    use HasFactory;

    protected $table = 'log_sisduk';

    protected $fillable = [
        'data_pemohon_id',
        'user_id',
        'documentable_type',
        'documentable_id',
        'nama_permohonan',
        'nama_pemohon',
        'status',
        'aksi',
        'respon',
        'respon_dokumen',
        'respon_at',
    ];

    protected $casts = [
        'respon_at' => 'datetime',
    ];

    // Scope untuk memfilter berdasarkan user
    public function scopeForUser($query, $userId = null)
    {
        $userId = $userId ?? Auth::id();
        return $query->where('user_id', $userId);
    }

    // Scope untuk admin (melihat semua data)
    public function scopeForAdmin($query)
    {
        return $query;
    }

    // Cek apakah dimiliki user
    public function isOwnedBy($userId = null)
    {
        $userId = $userId ?? Auth::id();
        return $this->user_id === $userId;
    }

    public function dataPemohon()
    {
        return $this->belongsTo(DataPemohon::class, 'data_pemohon_id');
    }

    public function dataSaksi()
    {
        return $this->belongsTo(DataSaksi::class, 'data_saksi_id');
    }

    public function documentable()
    {
        return $this->morphTo();
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Event: Auto-set user_id saat create
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->user_id && Auth::check()) {
                $model->user_id = Auth::id();
            }
        });
    }

    // Relasi file jika ada (optional)
    public function files()
    {
        return $this->hasMany(LogSisdukFile::class);
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getFotoFiles()
    {
        return $this->files()->where('file_type', 'foto')->get();
    }

    public function getDokumenFiles()
    {
        return $this->files()->where('file_type', 'dokumen')->get();
    }

    public function hasRespon()
    {
        return !empty($this->respon) || !empty($this->respon_dokumen) || $this->files()->exists();
    }

    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case 'Proses':
                return '<span class="badge bg-warning"><i class="bi bi-hourglass-split me-1"></i> Proses</span>';
            case 'Selesai':
                return '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Selesai</span>';
            case 'Ditolak':
                return '<span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Ditolak</span>';
            default:
                return '<span class="badge bg-secondary"><i class="bi bi-question-circle me-1"></i> ' . $this->status . '</span>';
        }
    }
}
