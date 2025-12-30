<?php

namespace App\Http\Controllers;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Http\Request;
use App\Models\GelarBangsawan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class GelarBangsawanController extends Controller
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

        return view('smart-governance.sisduk.GelarBangsawan.tampil', compact(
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
        return view('smart-governance.sisduk.GelarBangsawan.syarat');
    }

    public function store(Request $request)
    {
        try {
            // Validasi request
            $validatedData = $request->validate([
                // Data Pemohon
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

                // Pengajuan Gelar Bangsawan
                'gelar_bangsawan'               => 'required|string|max:255',
                'nama_lengkap_gelar_bangsawan'  => 'required|string|max:255',
                'dokumen_gelar_bangsawan'       => 'required|file|mimes:pdf|max:5120',
                // End Pengajuan Gelar Bangsawan
            ],[
                // Error Dokumen Gelar Bangsawan
                'gelar_bangsawan'   => 'Masukkan Nama Gelar Bangsawan',
                'nama_lengkap_gelar_bangsawan'  => 'Masukkan Nama Lengkap Gelar Bangsawan',
                'dokumen_gelar_bangsawan'   => 'Sertakan Dokumen Gelar Bangsawan',
                // End Error Dokumen Gelar Bangsawan

                // Error KTP Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error KTP Pemohon
            ]);

            Log::info('Validasi Gelar Bangsawan berhasil');

            // Tanda Tangan Pemohon
            $signatureFilename = null;
            if ($request->filled('tanda_tangan_digital')) {
                $signatureFilename = $this->saveBase64Image(
                    $request->tanda_tangan_digital, 
                    'signatures', 
                    $request->nik_pemohon . '_signature'
                );
            }

            // Foto Selfie
            $selfieFilename = null;
            if ($request->filled('foto_selfie')) {
                $selfieFilename = $this->saveBase64Image(
                    $request->foto_selfie, 
                    'selfies', 
                    $request->nik_pemohon . '_selfie'
                );
            }

            Log::info('Tanda Tangan dan Foto Selfie Pemohon berhasil disimpan');

            // KTP Pemohon 
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $extension = $file->getClientOriginalExtension();
                $filename = $request->nik_pemohon . '_ktp.' . $extension;
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }

            // Dokumen Gelar Bangsawan
            $dokumenGelarBangsawan = null;
            if ($request->hasFile('dokumen_gelar_bangsawan')) {
                $file = $request->file('dokumen_gelar_bangsawan');
                $extension = $file->getClientOriginalExtension();
                $filename = $request->nik_pemohon . '_gelar_bangsawan.' . $extension;
                $dokumenGelarBangsawan = $file->storeAs('dokumen_gelar_bangsawan', $filename, 'public');
                Log::info('Dokumen Gelar Bangsawan berhasil disimpan: ' . $dokumenGelarBangsawan);
            }

            // Ekspor Data Pemohon
            $data_pemohon = DataPemohon::create([
                'user_id'                   => Auth::id(),
                'nama_lengkap_pemohon'    => $validatedData['nama_lengkap_pemohon'],
                'jenis_kelamin_pemohon'   => $validatedData['jenis_kelamin_pemohon'],
                'no_kk_pemohon'           => $validatedData['no_kk_pemohon'],
                'nik_pemohon'             => $validatedData['nik_pemohon'],
                'no_telepon_pemohon'      => $validatedData['no_telepon_pemohon'],
                'kewarganegaraan_pemohon' => $validatedData['kewarganegaraan_pemohon'],
                'asal_desa_pemohon'       => $validatedData['asal_desa_pemohon'],
                'provinsi'                => $validatedData['provinsi'],
                'kabupaten'               => $validatedData['kabupaten'],
                'kecamatan'               => $validatedData['kecamatan'],
                'tanda_tangan_digital'    => $signatureFilename,
                'foto_selfie'             => $selfieFilename,
                'ktp_pemohon'             => $ktpPemohon,
            ]);

            Log::info('Data pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);

            // Ekspor Pengajuan Gelar Bangsawan
            $gelar_bangsawan = GelarBangsawan::create([
                'data_pemohon_id'               => $data_pemohon->id,
                'gelar_bangsawan'               => $validatedData['gelar_bangsawan'],
                'nama_lengkap_gelar_bangsawan'  => $validatedData['nama_lengkap_gelar_bangsawan'],
                'dokumen_gelar_bangsawan'       => $dokumenGelarBangsawan
            ]);

            Log::info('Pengajuan Gelar Bangsawan berhasil disimpan dengan ID: ' . $gelar_bangsawan->id);

            // Ekspor Data ke Log SISDUK
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $gelar_bangsawan->id,
                'documentable_type' => GelarBangsawan::class, // Menggunakan class constant
                'nama_permohonan'   => 'Pengajuan Gelar Bangsawan',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Pengajuan Gelar Bangsawan berhasil diajukan');

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error pada Pengajuan Gelar Bangsawan: ' . json_encode($e->errors()));
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada Pengajuan Gelar Bangsawan: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    private function saveBase64Image($base64Data, $folder, $filePrefix)
    {
        try {
            // Validasi input
            if (empty($base64Data)) {
                throw new \Exception('Data base64 kosong');
            }

            // Extract the content after the comma
            if (strpos($base64Data, ',') !== false) {
                $base64Data = explode(',', $base64Data)[1];
            }

            // Decode base64 data
            $imageData = base64_decode($base64Data);
            
            if ($imageData === false) {
                throw new \Exception('Gagal decode base64 data');
            }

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