<?php

namespace App\Http\Controllers;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\PengajuanKtpElektronik;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PengajuanKtpElektronikController extends Controller
{
    public function syarat()
    {
        return view('smart-governance.sisduk.PengajuanKTPElektronik.syarat');
    }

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

        return view('smart-governance.sisduk.PengajuanKTPElektronik.tampil', compact(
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

                // Pengajuan KTP Elektronik
                'dokumen_kartu_keluarga'    => 'required|file|mimes:pdf|max:5120'
            ],[
                // Error Pengajuan e-KTP
                'dokumen_kartu_keluarga.required'   => 'Sertakan Dokumen Kartu Keluarga',
                // End Error Pengajuan e-KTP

                // Error KTP Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error KTP Pemohon
            ]);

            Log::info('Validasi Dokumen KTP Elektronik berhasil');

            // Tanda Tangan Pemohon
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik . '_signature');
            // End Tanda Tangan Pemohon

            // Foto Selfie
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik . '_selfie');
            // End Foto Selfie

            Log::info('Tanda Tangan dan Foto Selfie Pemohon berhasil disimpan');
            // End Proses penyimpanan Tanda Tangan & Foto Selfie Pemohon

            // Dokumen Kartu Keluarga - Pengajuan KTP Elektronik
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End Dokumen Kartu Keluarga - Pengajuan KTP Elektronik

            // KTP Pemohon 
            $dokumenKK = null;
            if ($request->hasFile('dokumen_kartu_keluarga')) {
                $file = $request->file('dokumen_kartu_keluarga');
                $filename = $request->nik_pemohon . '.pdf';
                $dokumenKK = $file->storeAs('dokumen_kartu_keluarga', $filename, 'public');
                Log::info('Dokumen Kartu Keluarga berhasil disimpan: ' . $dokumenKK);
            }
            // End KTP Pemohon

            // Ekspor ke DB

            // Ekspor Data Pemohon
            $data_pemohon = DataPemohon::create([
                'user_id'                   => Auth::id(),
                'nama_lengkap_pemohon'    => $request->nama_lengkap_pemohon,
                'jenis_kelamin_pemohon'   => $request->jenis_kelamin_pemohon,
                'no_kk_pemohon'           => $request->no_kk_pemohon,
                'nik_pemohon'             => $request->nik_pemohon,
                'no_telepon_pemohon'      => $request->no_telepon_pemohon,
                'kewarganegaraan_pemohon' => $request->kewarganegaraan_pemohon,
                'asal_desa_pemohon'       => $request->asal_desa_pemohon,
                'provinsi'                  => $request->provinsi,
                'kabupaten'                 => $request->kabupaten,
                'kecamatan'                 => $request->kecamatan,
                'tanda_tangan_digital'    => $signatureFilename,
                'foto_selfie'             => $selfieFilename,
                'ktp_pemohon'             => $ktpPemohon,
            ]);

            Log::info('Data pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);
            // End Ekspor Data Pemohon

            // Ekspor Dokumen Cetak Ulang
            $pengajuan_ktp_elektronis = PengajuanKtpElektronik::create([
                'data_pemohon_id'       => $data_pemohon->id,
                'dokumen_kartu_keluarga'=> $dokumenKK,
            ]);

            Log::info('Dokumen Pengajuan KTP berhasil disimpan dengan ID: ' . $pengajuan_ktp_elektronis->id);
            // End Ekspor Dokumen Cetak Ulang

            // Ekspor Data ke Log SISDUK
            $log = LogSisduk::create([
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $pengajuan_ktp_elektronis->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\PengajuanKtpElektronik',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Pengajuan KTP Elektronik',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Pengajuan KTP Elektronik berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan KTP Elektronik: ' . $e->getMessage());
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
