<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use App\Models\DataValidasi;
use Illuminate\Http\Request;
use App\Models\AktaKelahiran;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\DataPengangkatanAnak;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DataPengangkatanAnakController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([

                // Validasi Data 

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
                // End

                // Validasiki Data Pengangkatan Anak

                // Data Anak
                'nik_anak'                      => 'required|string|max:16',
                'nama_lengkap_anak'             => 'required|string|max:255',
                'tempat_lahir_anak'             => 'required|string',
                'tanggal_lahir_anak'            => 'required|date',
                'jenis_kelamin_anak'            => 'required|in:Laki-laki,Perempuan',
                'nomor_akta_kelahiran'          => 'required|string',
                'tanggal_terbit'                => 'required|date',
                'kota_terbit'                   => 'required|string',
                'akta_kelahiran_anak'           => 'required|file|mimes:pdf|max:5120',
                // Data Anak

                // Data Orang Tua Kandung
                'nik_ibu_kandung'               => 'required|string|max:16',
                'nama_lengkap_ibu_kandung'      => 'required|string|max:16',
                'tanggal_lahir_ibu_kandung'     => 'required|date',
                'tempat_lahir_ibu_kandung'      => 'required|string',
                'kewarganegaraan_ibu_kandung'   => 'required|string',
                // 
                'nik_ayah_kandung'              => 'required|string|max:16',
                'nama_lengkap_ayah_kandung'     => 'required|string|max:16',
                'tanggal_lahir_ayah_kandung'    => 'required|date',
                'tempat_lahir_ayah_kandung'     => 'required|string|max:16',
                'kewarganegaraan_ayah_kandung'  => 'required|string|max:16',
                // 
                'nomor_akta_perkawinan_kandung' => 'required|string',
                'akta_perkawinan_kandung'       => 'required|file|mimes:pdf|max:5120',
                // Data Orang Tua Kandung

                // Data Orang Tua Angkat
                'nik_ibu_angkat'                => 'required|string|max:16',
                'nama_lengkap_ibu_angkat'       => 'required|string|max:16',
                'tanggal_lahir_ibu_angkat'      => 'required|date',
                'tempat_lahir_ibu_angkat'       => 'required|string|max:16',
                'kewarganegaraan_ibu_angkat'    => 'required|string|max:16',
                'nik_ayah_angkat'               => 'required|string|max:16',
                'nama_lengkap_ayah_angkat'      => 'required|string|max:16',
                'tanggal_lahir_ayah_angkat'     => 'required|date',
                'tempat_lahir_ayah_angkat'      => 'required|string|max:16',
                'kewarganegaraan_ayah_angkat'   => 'required|string|max:16',
                'nomor_akta_perkawinan_angkat'  => 'required|string',
                'akta_perkawinan_angkat'        => 'required|file|mimes:pdf|max:5120',
                // Data Orang Tua Angkat

                // End Data Pengangkatan Anak 
            ],[
                // Error Data Pengangkatan Anak
                'nik_anak.required'             => 'NIK wajib diisi',
                'nik_anak.size'                 => 'NIK harus 16 digit',
                'nik_anak.unique'               => 'NIK sudah terdaftar',
                'nama_lengkap_anak'             => 'Masukkan Nama Lengkap Anda',
                'tempat_lahir_anak.required'    => 'Masukkan Tempat Lahir Anak',
                'tanggal_lahir_anak.required'   => 'Masukkan Tanggal Lahir Anak',
                'jenis_kelamin_anak.required'   => 'Masukkan Jenis Kelamin Anak',
                'nomor_akta_kelahiran.required' => 'Masukkan Nomor Akta Kelahiran Anak',
                'tanggal_terbit.required'       => 'Masukkan Tanggal Terbit Akta Kelahiran Anak',
                'kota_terbit.required'          => 'Masukkan Kota Terbit Akta Kelahiran Anak',
                'akta_kelahiran_anak'           => 'Sertakan Dokumen Akta Kelahiran Anak',
                // End Error Data Pengangkatan Anak

                // Error Data Orang Tua Kandung
                'nik_ibu_kandung.required'                  => 'NIK wajib diisi',
                'nik_ibu_kandung.size'                      => 'NIK harus 16 digit',
                'nik_ibu_kandung.unique'                    => 'NIK sudah terdaftar',
                'nama_lengkap_ibu_kandung.required'         => 'Masukkan Nama Lengkap Ibu Kandung',
                'tanggal_lahir_ibu_kandung.required'        => 'Masukkan Tanggal Lahir Ibu Kandung',
                'tempat_lahir_ibu_kandung.required'         => 'Masukkan Tempat Lahir Ibu Kandung',
                'kewarganegaraan_ibu_kandung.required'      => 'Masukkan Kewarganegaraan Ibu Kandung',
                'nik_ayah_kandung.required'                 => 'NIK wajib diisi',
                'nik_ayah_kandung.size'                     => 'NIK harus 16 digit',
                'nik_ayah_kandung.unique'                   => 'NIK sudah terdaftar',
                'nama_lengkap_ayah_kandung.required'        => 'Masukkan Nama Lengkap Ayah Kandung',
                'tanggal_lahir_ayah_kandung.required'       => 'Masukkan Tanggal Lahir Ayah Kandung',
                'tempat_lahir_ayah_kandung.required'        => 'Masukkan Tempat Lahir Ayah Kandung',
                'kewarganegaraan_ayah_kandung.required'     => 'Masukkan Kewarganegaraan Ayah Kandung',
                'nomor_akta_perkawinan_kandung.required'    => 'Masukkan Nomor Akta Perkawinan',
                'akta_perkawinan_kandung.required'          => 'Sertakan Dokumen Akta Perkawinan',
                // End Error Data Orang Tua Kandung

                // Error Data Orang Tua Angkat
                'nik_ibu_angkat.required'               => 'NIK wajib diisi',
                'nik_ibu_angkat.size'                   => 'NIK harus 16 digit',
                'nik_ibu_angkat.unique'                 => 'NIK sudah terdaftar',
                'nama_lengkap_ibu_angkat.required'      => 'Masukkan Nama Lengkap Ibu Angkat',
                'tanggal_lahir_ibu_angkat.required'     => 'Masukkan Tanggal Lahir Ibu Angkat',
                'tempat_lahir_ibu_angkat.required'      => 'Masukkan Tempat Lahir Ibu Angkat',
                'kewarganegaraan_ibu_angkat.required'   => 'Masukkan Kewarganegaraan Ibu Angkat',
                'nik_ayah_angkat.required'              => 'NIK wajib diisi',
                'nik_ayah_angkat.size'                  => 'NIK harus 16 digit',
                'nik_ayah_angkat.unique'                => 'NIK sudah terdaftar',
                'nama_lengkap_ayah_angkat.required'     => 'Masukkan Nama Lengkap Ayah Angkat',
                'tanggal_lahir_ayah_angkat.required'    => 'Masukkan Tanggal Lahir Ayah Angkat',
                'tempat_lahir_ayah_angkat.required'     => 'Masukkan Tempat Lahir Ayah Angkat',
                'kewarganegaraan_ayah_angkat.required'  => 'Masukkan Kewarganegaraan Ayah Angkat',
                'nomor_akta_perkawinan_angkat.required' => 'Masukkan Nomor Akta Perkawinan',
                'akta_perkawinan_angkat.required'       => 'Sertakan Dokumen Akta Perkawinan',
                // End Error Data Orang Tua Angkat

                // Error Data Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error Data Pemohon
            ]);

            Log::info('Validasi data berhasil');
            // End Validasi Data

            // Tanda Tangan Pemohon
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik . '_signature');
            // End Tanda Tangan Pemohon

            // Foto Selfie Pemohon
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik . '_selfie');
            // End Foto Selfie Pemohon

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // Akta Perkawinan - Orang Tua Angkat
            $aktaPerkawinanAngkat = null;
            if ($request->hasFile('akta_perkawinan_angkat')) {
                $file = $request->file('akta_perkawinan_angkat');
                $filename = $request->nik_pemohon . '.pdf';
                $aktaPerkawinanAngkat = $file->storeAs('akta_perkawinan_angkat', $filename, 'public');
                Log::info('Dokumen Akta Perkawinan Orang Tua Angkat berhasil disimpan: ' . $aktaPerkawinanAngkat);
            }
            // End Akta Perkawinan - Orang Tua Angkat

            // Akta Perkawinan - Orang Tua Kandung
            $aktaPerkawinanKandung = null;
            if ($request->hasFile('akta_perkawinan_kandung')) {
                $file = $request->file('akta_perkawinan_kandung');
                $filename = $request->nik_pemohon . '.pdf';
                $aktaPerkawinanKandung = $file->storeAs('akta_perkawinan_kandung', $filename, 'public');
                Log::info('Dokumen Akta Perkawinan Orang Tua Kandung berhasil disimpan: ' . $aktaPerkawinanKandung);
            }
            // End Akta Perkawinan - Orang Tua Kandung

            // Dokumen Akta Kelahiran - Calon Anak Angkat
            $aktaKelahiranAnak = null;
            if ($request->hasFile('akta_kelahiran_anak')) {
                $file = $request->file('akta_kelahiran_anak');
                $filename = $request->nik_pemohon . '.pdf';
                $aktaKelahiranAnak = $file->storeAs('akta_kelahiran_anak', $filename, 'public');
                Log::info('Dokumen Akta Kelahiran Anak berhasil disimpan: ' . $aktaKelahiranAnak);
            }
            // End Dokumen Akta Kelahiran - Calon Anak Angkat

            // KTP Pemohon - Data Pemohon
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen Kartu Tanda Penduduk berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon - Data Pemohon

            // Ekspor ke DB - Data Pemohon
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
            // End Data Pemohon

            // Ekspor ke DB - Data Pengangkatan Anak
            $data_pengangkatan_anaks = DataPengangkatanAnak::create([
                'data_pemohon_id'               => $data_pemohon->id,

                // Data Anak Angkat
                'nik_anak'                      => $request->nik_anak,
                'nama_lengkap_anak'             => $request->nama_lengkap_anak,
                'tempat_lahir_anak'             => $request->tempat_lahir_anak,
                'tanggal_lahir_anak'            => $request->tanggal_lahir_anak,
                'jenis_kelamin_anak'            => $request->jenis_kelamin_anak,
                'nomor_akta_kelahiran'          => $request->nomor_akta_kelahiran,
                'tanggal_terbit'                => $request->tanggal_terbit,
                'kota_terbit'                   => $request->kota_terbit,
                'akta_kelahiran_anak'           => $aktaKelahiranAnak,
                // End Data Anak Angkat

                // Data Orang Tua Kandung
                'nik_ibu_kandung'               => $request->nik_ibu_kandung,
                'nama_lengkap_ibu_kandung'      => $request->nama_lengkap_ibu_kandung,
                'tanggal_lahir_ibu_kandung'     => $request->tanggal_lahir_ibu_kandung,
                'tempat_lahir_ibu_kandung'      => $request->tempat_lahir_ibu_kandung,
                'kewarganegaraan_ibu_kandung'   => $request->kewarganegaraan_ibu_kandung,
                'nik_ayah_kandung'              => $request->nik_ayah_kandung,
                'nama_lengkap_ayah_kandung'     => $request->nama_lengkap_ayah_kandung,
                'tanggal_lahir_ayah_kandung'    => $request->tanggal_lahir_ayah_kandung,
                'tempat_lahir_ayah_kandung'     => $request->tempat_lahir_ayah_kandung,
                'kewarganegaraan_ayah_kandung'  => $request->kewarganegaraan_ayah_kandung,
                'nomor_akta_perkawinan_kandung' => $request->nomor_akta_perkawinan_kandung,
                'akta_perkawinan_kandung'       => $aktaPerkawinanKandung,
                // End Data Orang Tua Kandung

                // Data Orang Tua Angkat
                'nik_ibu_angkat'                => $request->nik_ibu_angkat,
                'nama_lengkap_ibu_angkat'       => $request->nama_lengkap_ibu_angkat,
                'tanggal_lahir_ibu_angkat'      => $request->tanggal_lahir_ibu_angkat,
                'tempat_lahir_ibu_angkat'       => $request->tempat_lahir_ibu_angkat,
                'kewarganegaraan_ibu_angkat'    => $request->kewarganegaraan_ibu_angkat,
                'nik_ayah_angkat'               => $request->nik_ayah_angkat,
                'nama_lengkap_ayah_angkat'      => $request->nama_lengkap_ayah_angkat,
                'tanggal_lahir_ayah_angkat'     => $request->tanggal_lahir_ayah_angkat,
                'tempat_lahir_ayah_angkat'      => $request->tempat_lahir_ayah_angkat,
                'kewarganegaraan_ayah_angkat'   => $request->kewarganegaraan_ayah_angkat,
                'nomor_akta_perkawinan_angkat'  => $request->nomor_akta_perkawinan_angkat,
                'akta_perkawinan_angkat'        => $aktaPerkawinanAngkat,
                // End Data Orang Tua Angkat
            ]);

            Log::info('Data Pengangkatan Anak berhasil disimpan dengan ID: ' . $data_pengangkatan_anaks->id);
            // End Data Pengangkatan Anak

            // Mengambil Value dari database
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $data_pengangkatan_anaks->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\DataPengangkatanAnak',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Dokumen Pengangkatan Anak',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);
            // End Log SISDUK

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Data Pengangkatan Anak berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Data Pengangkatan Anak: ' . $e->getMessage());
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

        return view('smart-governance.sisduk.DataPengangkatanAnak.form', compact(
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
        return view('smart-governance.sisduk.DataPengangkatanAnak.syarat');
    }


    public function preview()
    {
        return view('smart-governance.sisduk.DataPengangkatanAnak.preview');
    }
}
