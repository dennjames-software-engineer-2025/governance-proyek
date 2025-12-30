<?php

namespace App\Http\Controllers;

use App\Models\LogPedas;
use App\Models\DataPemohon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\PengaduanDesa;
use Illuminate\Support\Facades\File;

class LogPedasController extends Controller
{
    public function show()
    {
        $logPedas = LogPedas::all();
        return view('smart-governance.pengaduan.log', compact('logPedas'));
    }

    public function destroy($id)
    {
        $logPedas = LogPedas::findOrFail($id);
        $logPedas->delete();
        return redirect()->route('halamanlogpedas')->with('success', 'Data berhasil dihapus.');
    }

    public function preview($id)
    {
        try {
            $log = LogPedas::findOrFail($id);

            // Menggunakan relasi yang sudah diperbaiki
            $document = PengaduanDesa::where('id', $log->pengaduan_desa_id)->first();

            if (!$document) {
                // Mencoba mencari berdasarkan data_pemohon_id (untuk data lama)
                $document = PengaduanDesa::where('data_pemohon_id', $log->data_pemohon_id)->first();
            }

            if (!$document) {
                return redirect()->route('halamanlogpedas')
                    ->with('error', 'Dokumen pengaduan tidak ditemukan');
            }

            return view('smart-governance.pengaduan.preview', compact('log', 'document'));
        } catch (\Exception $e) {
            return redirect()->route('halamanlogpedas')
                ->with('error', 'Log pengaduan tidak ditemukan: ' . $e->getMessage());
        }
    }

    public function downloadFoto($id)
    {
        try {
            $logPedas = LogPedas::findOrFail($id);

            if (!$logPedas->foto_respon) {
                return redirect()->back()->with('error', 'Foto tidak tersedia');
            }

            $filePath = public_path('uploads/respon-pedas/' . $logPedas->foto_respon);

            if (File::exists($filePath)) {
                return response()->download($filePath);
            }

            return redirect()->back()->with('error', 'File foto tidak ditemukan');
        } catch (\Exception $e) {
            Log::error("Error saat download foto: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat download foto: ' . $e->getMessage());
        }
    }

    public function downloadDokumen($id)
    {
        try {
            $logPedas = LogPedas::findOrFail($id);

            if (!$logPedas->dokumen_respon) {
                return redirect()->back()->with('error', 'Dokumen tidak tersedia');
            }

            $filePath = public_path('uploads/respon-pedas/' . $logPedas->dokumen_respon);

            if (File::exists($filePath)) {
                return response()->download($filePath);
            }

            return redirect()->back()->with('error', 'File dokumen tidak ditemukan');
        } catch (\Exception $e) {
            Log::error("Error saat download dokumen: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat download dokumen: ' . $e->getMessage());
        }
    }
}
