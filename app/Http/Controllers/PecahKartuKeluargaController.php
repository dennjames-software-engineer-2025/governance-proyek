<?php

namespace App\Http\Controllers;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\PecahKartuKeluarga;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PecahKartuKeluargaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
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

        return view('smart-governance.sisduk.PecahKartuKeluarga.tampil', compact(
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

    /**
     * Show the form for creating a new resource.
     */
    public function syarat()
    {
        return view('smart-governance.sisduk.PecahKartuKeluarga.syarat');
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

                // Cetak Ulang Kartu Keluarga
                'nik_anggota_keluarga_satu'   => 'string|max:255',
                'nama_lengkap_satu'         => 'string|max:255',
                'status_hubungan_satu'      => 'string|max:255',
                'nik_anggota_keluarga_dua'    => 'string|max:255',
                'nama_lengkap_dua'          => 'string|max:255',
                'status_hubungan_dua'       => 'string|max:255',
                'nik_anggota_keluarga_tiga'   => 'string|max:255',
                'nama_lengkap_tiga'         => 'string|max:255',
                'status_hubungan_tiga'      => 'string|max:255',
            ],[
                // Error Data Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error Data Pemohon

                // Error Dokumen Pecah KK

                // KK 1
                'nik_anggota_keluarga_satu.required'    => 'No NIK wajib diisi',
                'nik_anggota_keluarga_satu.uniqure'    => 'No NIK harus 16 digit',
                'nik_anggota_keluarga_satu.size'    => 'No NIK sudah terdaftar',
                'nama_lengkap_satu.required'    => 'Isi Nama Lengkap Anda',
                'status_hubungan_satu.required' => 'Isi Status hubungan Anda',
                // End KK 1

                // KK 2
                'nik_anggota_keluarga_dua.required'    => 'No NIK wajib diisi',
                'nik_anggota_keluarga_dua.uniqure'    => 'No NIK harus 16 digit',
                'nik_anggota_keluarga_dua.size'    => 'No NIK sudah terdaftar',
                'nama_lengkap_dua.required'    => 'Isi Nama Lengkap Anda',
                'status_hubungan_dua.required' => 'Isi Status hubungan Anda',
                // End KK 2

                // KK 3
                'nik_anggota_keluarga_tiga.required'    => 'No NIK wajib diisi',
                'nik_anggota_keluarga_tiga.uniqure'    => 'No NIK harus 16 digit',
                'nik_anggota_keluarga_tiga.size'    => 'No NIK sudah terdaftar',
                'nama_lengkap_tiga.required'    => 'Isi Nama Lengkap Anda',
                'status_hubungan_tiga.required' => 'Isi Status hubungan Anda',
                // End KK 3

                // End Error Dokumen Pecah KK

                // Error Data Saksi
                'nama_lengkap_saksi.required'   => 'Nama Saksi wajib diisi',
                'no_nik_saksi.required'         => 'NIK Saksi wajib diisi',
                'no_nik_saksi.size'             => 'No NIK harus 16 digit',
                'no_nik_saksi.unique'           => 'No NIK sudah terdaftar',
                'kewarganegaraan_saksi.required'         => 'Kewarganegaraan Saksi wajib diisi',
                'ktp_saksi.required'                     => 'Sertakan KTP Saksi !',
                // End Error Data Saksi
            ]);

            Log::info('Validasi Dokumen Cetak Ulang berhasil');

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

            // KTP Pemohon 
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon

            // KTP Saksi 
            $ktpSaksi = null;
            if ($request->hasFile('ktp_saksi')) {
                $file = $request->file('ktp_saksi');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpSaksi = $file->storeAs('ktp_saksi', $filename, 'public');
                Log::info('Dokumen KTP Saksi berhasil disimpan: ' . $ktpSaksi);
            }
            // End KTP Saksi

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

            // Simpan Data Saksi
            $data_saksi = DataSaksi::create([
                'nama_lengkap_saksi'    => $request->nama_lengkap_saksi,
                'no_nik_saksi'          => $request->no_nik_saksi,
                'kewarganegaraan_saksi' => $request->kewarganegaraan_saksi,
                'ktp_saksi'             => $ktpSaksi,
            ]);

            // Ekspor Dokumen Cetak Ulang
            $pecah_kartu_keluargas = PecahKartuKeluarga::create([
                'data_pemohon_id'           => $data_pemohon->id,
                'data_saksi_id'             => $data_saksi->id,
                'nik_anggota_keluarga_satu' => $request->nik_anggota_keluarga_satu,
                'nama_lengkap_satu'         => $request->nama_lengkap_satu,
                'status_hubungan_satu'      => $request->status_hubungan_satu,
                'nik_anggota_keluarga_dua'  => $request->nik_anggota_keluarga_dua,
                'nama_lengkap_dua'          => $request->nama_lengkap_dua,
                'status_hubungan_dua'       => $request->status_hubungan_dua,
                'nik_anggota_keluarga_tiga' => $request->nik_anggota_keluarga_tiga,
                'nama_lengkap_tiga'         => $request->nama_lengkap_tiga,
                'status_hubungan_tiga'      => $request->status_hubungan_tiga,
            ]);

            Log::info('Dokumen Cetak Ulang berhasil disimpan dengan ID: ' . $pecah_kartu_keluargas->id);
            // End Ekspor Dokumen Cetak Ulang

            Log::info('Data saksi berhasil disimpan dengan ID: ' . $data_saksi->id);

            // Ekspor Data ke Log SISDUK
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $pecah_kartu_keluargas->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\PecahKartuKeluarga',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Pecah Kartu Keluarga',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Dokumen Pecah Kartu Keluarga berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Dokumen Pecah Kartu Keluarga: ' . $e->getMessage());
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
