<?php

namespace App\Http\Controllers;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\GelarKeagamaan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class GelarKeagamaanController extends Controller
{
    public function form()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Mengambil Data Register dari Tabel Users_id
        $user = Auth::user();

        // Validasi data user
        if (!$user) {
            return redirect()->route('login')->with('error', 'Sesi login telah berakhir');
        }

        $nama_lengkap           = $user->name ?? '';
        $no_kk                  = $user->no_kk ?? '';
        $nik                    = $user->nik ?? '';
        $nomor_telepon          = $user->nomor_telepon ?? '';
        $kabupaten              = $user->kabupaten ?? '';
        $provinsi               = $user->provinsi ?? '';
        $asal_desa_pemohon      = $user->asal_desa_pemohon ?? '';
        $jenis_kelamin          = $user->jenis_kelamin ?? '';
        $kecamatan              = $user->kecamatan ?? '';
        $kewarganegaraan        = $user->kewarganegaraan ?? 'Indonesia';

        return view('smart-governance.sisduk.GelarKeagamaan.tampil', compact(
            'nama_lengkap',
            'no_kk',
            'nik',
            'nomor_telepon',
            'kabupaten',
            'provinsi',
            'asal_desa_pemohon',
            'jenis_kelamin',
            'kecamatan',
            'kewarganegaraan'
        ));
    }

    public function syarat()
    {
        return view('smart-governance.sisduk.GelarKeagamaan.syarat');
    }

    public function store(Request $request)
    {
        try {
            $request->validate([
                //Data Pemohon
                'nama_lengkap_pemohon'      => 'required|string|max:255',
                'jenis_kelamin_pemohon'     => 'required|in:Laki-laki,Perempuan',
                'no_kk_pemohon'             => 'required|string|max:16',
                'nik_pemohon'               => 'required|string|max:16',
                'no_telepon_pemohon'        => 'required|string',
                'kewarganegaraan_pemohon'   => 'required|string|max:100',
                'asal_desa_pemohon'         => 'required|string|max:100',
                'provinsi'                  => 'required|string|max:100',
                'kabupaten'                 => 'required|string|max:100',
                'kecamatan'                 => 'required|string|max:100',
                'tanda_tangan_digital'      => 'required|string',
                'foto_selfie'               => 'required|string',
                'ktp_pemohon'               => 'required|file|mimes:jpeg,jpg,png|max:5120',
                // End Data Pemohon

                // Pengajuan Gelar Keagamaan - DIPERBAIKI
                'gelar_keagamaan'               => 'required|string|max:255',
                'nama_lengkap_gelar_keagamaan'  => 'required|string|max:255',
                'dokumen_gelar_keagamaan'       => 'required|file|mimes:pdf|max:5120',
                // End Pengajuan Gelar Keagamaan
            ],[
                // Error Dokumen Gelar Keagamaan
                'gelar_keagamaan'   => 'Masukkan Gelar Keagamaan',
                'nama_lengkap_gelar_keagamaan'  => 'Masukkan Nama Lengkap Gelar Keagamaan',
                'dokumen_gelar_keagamaan'   => 'Sertakan Dokumen Gelar Keagamaan',
                // End Error Dokumen Gelar Keagamaan

                // Error KTP Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error KTP Pemohon
            ]);

            Log::info('Validasi Gelar Keagamaan berhasil');

            // Tanda Tangan Pemohon
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik_pemohon . '_signature');
            // End Tanda Tangan Pemohon

            // Foto Selfie
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');
            // End Foto Selfie

            Log::info('Tanda Tangan dan Foto Selfie Pemohon berhasil disimpan');

            // KTP Pemohon 
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '_ktp.' . $file->getClientOriginalExtension();
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon

            // Dokumen Gelar Keagamaan
            $dokumenGelarKeagamaan = null;
            if ($request->hasFile('dokumen_gelar_keagamaan')) {
                $file = $request->file('dokumen_gelar_keagamaan');
                $filename = $request->nik_pemohon . '_gelar_keagamaan.pdf';
                $dokumenGelarKeagamaan = $file->storeAs('dokumen_gelar_keagamaan', $filename, 'public');
                Log::info('Dokumen Gelar Keagamaan berhasil disimpan: ' . $dokumenGelarKeagamaan);
            }
            // End Dokumen Gelar Keagamaan

            // Ekspor ke DB

            // Ekspor Data Pemohon
            $data_pemohon = DataPemohon::create([
                'user_id'                   => Auth::id(),
                'nama_lengkap_pemohon'      => $request->nama_lengkap_pemohon,
                'jenis_kelamin_pemohon'     => $request->jenis_kelamin_pemohon,
                'no_kk_pemohon'             => $request->no_kk_pemohon,
                'nik_pemohon'               => $request->nik_pemohon,
                'no_telepon_pemohon'        => $request->no_telepon_pemohon,
                'kewarganegaraan_pemohon'   => $request->kewarganegaraan_pemohon,
                'asal_desa_pemohon'         => $request->asal_desa_pemohon,
                'provinsi'                  => $request->provinsi,
                'kabupaten'                 => $request->kabupaten,
                'kecamatan'                 => $request->kecamatan,
                'tanda_tangan_digital'      => $signatureFilename,
                'foto_selfie'               => $selfieFilename,
                'ktp_pemohon'               => $ktpPemohon,
            ]);

            Log::info('Data pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);
            // End Ekspor Data Pemohon

            // Ekspor Pengajuan Gelar Keagamaan - DIPERBAIKI
            $gelar_keagamaan = GelarKeagamaan::create([
                'data_pemohon_id'               => $data_pemohon->id,
                'gelar_keagamaan'               => $request->gelar_keagamaan,
                'nama_lengkap_gelar_keagamaan'  => $request->nama_lengkap_gelar_keagamaan,
                'dokumen_gelar_keagamaan'       => $dokumenGelarKeagamaan
            ]);

            Log::info('Pengajuan Gelar Keagamaan berhasil disimpan dengan ID: ' . $gelar_keagamaan->id);
            // End Ekspor Pengajuan Gelar Keagamaan

            // Ekspor Data ke Log SISDUK
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $gelar_keagamaan->id,
                'documentable_type' => 'App\Models\GelarKeagamaan',
                'nama_permohonan'   => 'Pengajuan Gelar Keagamaan',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Pengajuan Gelar Keagamaan berhasil diajukan');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error pada Pengajuan Gelar Keagamaan: ' . json_encode($e->errors()));
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada Pengajuan Gelar Keagamaan: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    private function saveBase64Image($base64Data, $folder, $filePrefix)
    {
        try {
            // Extract the content after the comma
            if (strpos($base64Data, ',') !== false) {
                $base64Data = explode(',', $base64Data)[1];
            }

            // Decode base64 data
            $imageData = base64_decode($base64Data);

            // Generate a unique filename
            $filename = $filePrefix . '_' . Str::random(10) . '.png';

            // Ensure the directory exists
            $directory = storage_path('app/public/' . $folder);
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Save the file
            Storage::disk('public')->put($folder . '/' . $filename, $imageData);

            Log::info('Berhasil menyimpan gambar: ' . $folder . '/' . $filename);

            // Return the filename
            return $folder . '/' . $filename;
        } catch (\Exception $e) {
            Log::error('Error saat menyimpan gambar: ' . $e->getMessage());
            throw $e;
        }
    }
}