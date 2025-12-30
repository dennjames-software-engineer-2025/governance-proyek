<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LogSisdukFile extends Model
{
    use HasFactory;

    protected $table = 'log_sisduk_files';

    protected $fillable = [
        'log_sisduk_id',
        'file_name',
        'file_path',
        'file_size',
        'file_type', // 'foto' atau 'dokumen'
        'uploaded_by', // 'user' atau 'admin'
        'mime_type'
    ];

    // Relasi dengan LogSisduk
    public function logSisduk()
    {
        return $this->belongsTo(LogSisduk::class, 'log_sisduk_id');
    }

    // Method untuk cek apakah file adalah gambar
    public function isImage()
    {
        $imageTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        return in_array($this->mime_type, $imageTypes);
    }

    // Method untuk mendapatkan icon file berdasarkan ekstensi
    public function getFileIconAttribute()
    {
        $extension = strtolower(pathinfo($this->file_name, PATHINFO_EXTENSION));

        $icons = [
            'pdf' => 'bi bi-file-earmark-pdf',
            'doc' => 'bi bi-file-earmark-word',
            'docx' => 'bi bi-file-earmark-word',
            'xls' => 'bi bi-file-earmark-excel',
            'xlsx' => 'bi bi-file-earmark-excel',
            'ppt' => 'bi bi-file-earmark-ppt',
            'pptx' => 'bi bi-file-earmark-ppt',
            'jpg' => 'bi bi-file-earmark-image',
            'jpeg' => 'bi bi-file-earmark-image',
            'png' => 'bi bi-file-earmark-image',
            'gif' => 'bi bi-file-earmark-image',
            'zip' => 'bi bi-file-earmark-zip',
            'rar' => 'bi bi-file-earmark-zip',
        ];

        return $icons[$extension] ?? 'bi bi-file-earmark';
    }

    // Method untuk format ukuran file
    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    // Method untuk mendapatkan URL download
    public function getDownloadUrlAttribute()
    {
        return route('downloadfile', $this->id);
    }

    // Method untuk cek apakah file exists di storage
    public function fileExists()
    {
        return Storage::exists($this->file_path);
    }
}
