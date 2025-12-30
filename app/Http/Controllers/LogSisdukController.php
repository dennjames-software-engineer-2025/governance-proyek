<?php

namespace App\Http\Controllers;

use App\Models\LogSisduk;
use App\Models\LogSisdukFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class LogSisdukController extends Controller
{
    public function show()
    {
        $logSisduk = LogSisduk::with('files')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('smart-governance.sisduk.LogSisduk.log', compact('logSisduk'));
    }

    public function destroy($id)
{
    try {
        $log = LogSisduk::where('id', $id)
            ->where('user_id', Auth::id())
            ->first();
        
        if (!$log) {
            return back()->with('error', 'Data tidak ditemukan atau Anda tidak memiliki akses.');
        }
        
        // Cek apakah status sudah selesai
        if ($log->status === 'Selesai') {
            return back()->with('error', 'Tidak dapat menghapus pengajuan yang sudah selesai.');
        }
        
        // Hapus file-file terkait
        foreach ($log->files as $file) {
            if (Storage::exists($file->file_path)) {
                Storage::delete($file->file_path);
            }
        }
        
        // Hapus respon dokumen jika ada
        if ($log->respon_dokumen && Storage::exists($log->respon_dokumen)) {
            Storage::delete($log->respon_dokumen);
        }
        
        // Simpan nama permohonan untuk pesan sukses
        $namaPermohonan = $log->nama_permohonan;
        
        // Hapus data dari database
        $log->delete();
        
        return redirect()->route('log.sisduk.index')
            ->with('success', "Permohonan '{$namaPermohonan}' berhasil dihapus.");
            
    } catch (\Exception $e) {
        // Log error untuk debugging
        Log::error('Error deleting LogSisduk: ' . $e->getMessage());
        
        return back()->with('error', 'Terjadi kesalahan saat menghapus data. Silakan coba lagi.');
    }
}

    public function preview($id)
    {
        $log = LogSisduk::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$log->documentable_type || !$log->documentable_id) {
            return back()->with('error', 'Informasi dokumen tidak lengkap.');
        }

        $viewMap = [ // <-- mapping seperti semula
            'App\Models\AktaKelahiran'              => 'smart-governance.sisduk.AktaKelahiran.preview',
            'App\Models\AktaKematian'               => 'smart-governance.sisduk.AktaKematian.preview',
            'App\Models\AktaPerceraian'             => 'smart-governance.sisduk.AktaPerceraian.preview',
            'App\Models\AktaPerkawinan'             => 'smart-governance.sisduk.AktaPerkawinan.preview',
            'App\Models\Legalisir'                  => 'smart-governance.sisduk.Legalisir.preview',
            'App\Models\Keabsahan'                  => 'smart-governance.sisduk.Keabsahan.preview',
            'App\Models\PerubahanAktaKelahiran'     => 'smart-governance.sisduk.PerubahanAktaKelahiran.preview',
            'App\Models\PerubahanAktaKematian'      => 'smart-governance.sisduk.PerubahanAktaKematian.preview',
            'App\Models\PerubahanAktaPerceraian'    => 'smart-governance.sisduk.PerubahanAktaPerceraian.preview',
            'App\Models\PerubahanAktaPerkawinan'    => 'smart-governance.sisduk.PerubahanAktaPerkawinan.preview',
            'App\Models\CetakUlangDokumen'          => 'smart-governance.sisduk.CetakUlangDokumenKependudukan.preview',
            'App\Models\DataPengangkatanAnak'       => 'smart-governance.sisduk.DataPengangkatanAnak.preview',
            'App\Models\GelarAkademis'              => 'smart-governance.sisduk.GelarAkademis.preview',
            'App\Models\GelarBangsawan'             => 'smart-governance.sisduk.GelarBangsawan.preview',
            'App\Models\GelarKeagamaan'             => 'smart-governance.sisduk.GelarKeagamaan.preview',
            'App\Models\PecahKartuKeluarga'         => 'smart-governance.sisduk.PecahKartuKeluarga.preview',
            'App\Models\PengajuanKtpElektronik'     => 'smart-governance.sisduk.PengajuanKtpElektronik.preview',
        ];

        $viewName = $viewMap[$log->documentable_type] ?? null;

        if (!$viewName || !class_exists($log->documentable_type)) {
            return back()->with('error', 'Tipe dokumen tidak dikenali.');
        }

        $document = $log->documentable_type::where('id', $log->documentable_id)
            ->whereHas('logSisduk', function ($query) {
                $query->where('user_id', Auth::id());
            })->first();

        if (!$document) {
            return back()->with('error', 'Dokumen tidak ditemukan.');
        }

        return view($viewName, compact('document', 'log'));
    }

    public function detail($id)
    {
        $log = LogSisduk::with(['DataPemohon', 'user', 'files'])
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $document = $log->documentable ?? null;
        $ambilFile = $log->DataPemohon->nik_pemohon ?? null;

        return view('smart-governance.sisduk.LogSisduk.detail', compact('log', 'document', 'ambilFile'));
    }

    public function downloadDocument($id)
    {
        $log = LogSisduk::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$log->aksi || !Storage::exists('public/sisduk/dokumen/' . $log->aksi)) {
            return back()->with('error', 'Dokumen tidak ditemukan.');
        }

        return Storage::download('public/sisduk/dokumen/' . $log->aksi);
    }

    // public function downloadFile($fileId)
    // {
    //     $file = LogSisdukFile::whereHas('logSisduk', function ($query) {
    //         $query->where('user_id', Auth::id());
    //     })->findOrFail($fileId);

    //     if (!Storage::exists($file->file_path)) {
    //         return back()->with('error', 'File tidak ditemukan.');
    //     }

    //     return Storage::download($file->file_path, $file->file_name);
    // }

    public function viewRespon($id)
    {
        $log = LogSisduk::with('files')
            ->where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        return view('smart-governance.sisduk.LogSisduk.view-respon', compact('log'));
    }
}
