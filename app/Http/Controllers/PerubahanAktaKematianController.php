<?php

namespace App\Http\Controllers;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use App\Models\AktaKematian;
use App\Models\DataValidasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PerubahanAktaKematian;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PerubahanAktaKematianController extends Controller
{

    public function store(Request $request)
    {
        try {
            $request->validate([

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

                // Data Perubahan Akta Kematian
                'kartu_keluarga_almarhum'   => 'required|file|mimes:pdf|max:5120',
                'akta_kematian_almarhum'    => 'required|file|mimes:pdf|max:5120',
                'ktp_almarhum'              => 'required|file|mimes:jpeg,jpg,png|max:5120',
                'alasan_perubahan'          => 'required|string|max:255',

                // Data Saksi
                'nama_lengkap_saksi'        => 'required|string|max:255',
                'no_nik_saksi'              => 'required|string|max:16',
                'kewarganegaraan_saksi'     => 'required|string|max:100',
                'ktp_saksi'                 => 'required|file|mimes:jpeg,jpg,png|max:5120',

                // Data Validasi
                'kk_hubungan'       => 'required|file|mimes:pdf|max:5120',
                'hubungan_pemohon'  => 'required|string',
            ],[
                // Error KTP Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error KTP Pemohon

                // Error Perubahan Akta Kematian
                'alasan_perubahan.required' => 'Jelaskan Alasan Perubahan',
                'kartu_keluarga_almarhum.required'  => 'Sertakan Dokumen KK Almarhum',
                'akta_kematian_almarhum.required'  => 'Sertakan Dokumen Akta Kematian Almarhum',
                'ktp_almarhum.required'  => 'Sertakan Dokumen KTP Almarhum',
                // End Error Perubahan Akta Kematian

                // Error Data Saksi
                'nama_lengkap_saksi.required'   => 'Nama Saksi wajib diisi',
                'no_nik_saksi.required'         => 'NIK Saksi wajib diisi',
                'no_nik_saksi.size'             => 'No NIK harus 16 digit',
                'no_nik_saksi.unique'           => 'No NIK sudah terdaftar',
                'kewarganegaraan_saksi'         => 'Kewarganegaraan Saksi wajib diisi',
                'ktp_saksi'                     => 'Sertakan KTP Saksi !',
                // End Error Data Saksi

                // Error Data Validasi
                'hubungan_pemohon'  => 'Jelaskan hubungan anda dengan Pemohon !',
                'kk_hubungan'       => 'Sertakan dokumen KK Anda',
                // End Error Data Validasi
            ]);

            Log::info('Validasi data berhasil');

            // Process digital signature
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik_pemohon . '_signature');
            
            // Process selfie photo
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // Akta Kematian Almarhum - Perubahan Akta Kematian
            $aktaKematianAlmarhum = null;
            if ($request->hasFile('akta_kematian_almarhum')) {
                $file = $request->file('akta_kematian_almarhum');
                $filename = $request->nik_pemohon . '.pdf';
                $aktaKematianAlmarhum = $file->storeAs('akta_kematian_almarhum', $filename, 'public');
                Log::info('Dokumen Akta Kematian berhasil disimpan: ' . $aktaKematianAlmarhum);
            }
            // End Akta Kematian Almarhum - Perubahan Akta Kematian

            // Kartu Keluarga Almarhum - Perubahan Akta Kematian
            $kartuKeluargaAlmarhum = null;
            if ($request->hasFile('kartu_keluarga_almarhum')) {
                $file = $request->file('kartu_keluarga_almarhum');
                $filename = $request->nik_pemohon . '.pdf';
                $kartuKeluargaAlmarhum = $file->storeAs('kartu_keluarga_almarhum', $filename, 'public');
                Log::info('Dokumen Kartu Keluarga Almarhum berhasil disimpan: ' . $kartuKeluargaAlmarhum);
            }
            // End Kartu Keluarga Almarhum - Perubahan Akta Kematian

            // KTP Almarhum - Perubahan Akta Kematian
            $ktpAlmarhum = null;
            if ($request->hasFile('ktp_almarhum')) {
                $file = $request->file('ktp_almarhum');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpAlmarhum = $file->storeAs('ktp_almarhum', $filename, 'public');
                Log::info('Dokumen KTP Almarhum berhasil disimpan: ' . $ktpAlmarhum);
            }
            // End KTP Almarhum - Perubahan Akta Kematian

            // Kartu Keluarga Hubungan - Data Validasi
            $kkHubungan = null;
            if ($request->hasFile('kk_hubungan')) {
                $file = $request->file('kk_hubungan');
                $filename = $request->nik_pemohon . '.pdf';
                $kkHubungan = $file->storeAs('kk_hubungan', $filename, 'public');
                Log::info('Dokumen kelahiran berhasil disimpan: ' . $kkHubungan);
            }
            // End Kartu Keluarga Hubungan - Data Validasi

            // KTP Pemohon - Data Pemohon
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon - Data Pemohon

            // KTP Saksi - Data Saksi
            $ktpSaksi = null;
            if ($request->hasFile('ktp_saksi')) {
                $file = $request->file('ktp_saksi');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpSaksi = $file->storeAs('ktp_saksi', $filename, 'public');
                Log::info('Dokumen KTP Saksi berhasil disimpan: ' . $ktpSaksi);
            }
            // End KTP Saksi - Data Saksi

            // Simpan Data Pemohon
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

            Log::info('Data Pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);
            // End Data Pemohon

            // Simpan data saksi
            $data_saksi = DataSaksi::create([
                'nama_lengkap_saksi'    => $request->nama_lengkap_saksi,
                'no_nik_saksi'          => $request->no_nik_saksi,
                'kewarganegaraan_saksi' => $request->kewarganegaraan_saksi,
                'ktp_saksi'             => $ktpSaksi
            ]);

            Log::info('Data Saksi berhasil disimpan dengan ID: ' . $data_saksi->id);
            // End Data Saksi 

            // Simpan Data Validasi
            $data_validasi = DataValidasi::create([
                'kk_hubungan'       => $kkHubungan,
                'hubungan_pemohon'  => $request->hubungan_pemohon,
            ]);

            Log::info('Data Akta Validasi berhasil disimpan dengan ID: ' . $data_validasi->id);
            // End Data Validasi
            
            // Simpan Data Perubahan Akta Kematian
            $perubahanAktaKematian = PerubahanAktaKematian::create([
                'data_pemohon_id'           => $data_pemohon->id,
                'data_saksi_id'             => $data_saksi->id,
                'data_validasi_id'          => $data_validasi->id,
                'kartu_keluarga_almarhum'   => $kartuKeluargaAlmarhum,
                'ktp_almarhum'              => $ktpAlmarhum,
                'akta_kematian_almarhum'    => $aktaKematianAlmarhum,
                'alasan_perubahan'          => $request->alasan_perubahan
            ]);

            Log::info('Data Perubahan Akta Kematian berhasil disimpan dengan ID: ' . $perubahanAktaKematian->id);
            // End Data Perubahan Akta Kematian

            // Simpan log
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $perubahanAktaKematian->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\PerubahanAktaKematian',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Perubahan Akta Kematian',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Perubahan Akta Kematian berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Perubahan Akta Kematian: ' . $e->getMessage());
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

    public function syarat()
    {
        return view('smart-governance.sisduk.PerubahanAktaKematian.syarat');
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

        return view('smart-governance.sisduk.PerubahanAktaKematian.tampil', compact(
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
}
