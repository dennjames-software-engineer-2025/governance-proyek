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
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;


class AktaKelahiranController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Debug: Cek semua data yang diterima
            Log::info('Data yang diterima:', $request->all());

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

                // Data Akta Kelahiran
                'nama_lengkap'              => 'required|string|max:255',
                'jenis_kelamin'             => 'required|in:Laki-laki,Perempuan',
                'tempat_lahir'              => 'required|string|max:255',
                'tanggal_lahir'             => 'required|date',
                'nama_ayah'                 => 'required|string|max:255',
                'nama_ibu'                  => 'required|string|max:255',
                'anak_ke'                   => 'required|integer|min:1',
                'nik'                       => 'required|string|max:16', // Ini field NIK anak
                'no_kk'                     => 'required|string|max:16',
                'kewarganegaraan'           => 'required|string|max:100',
                'dokumen_kelahiran'         => 'required|file|mimes:pdf|max:5120',
                'kartu_keluarga_kelahiran'  => 'required|file|mimes:pdf|max:5120',

                // Data Saksi
                'nama_lengkap_saksi'        => 'required|string|max:255',
                'no_nik_saksi'              => 'required|string|max:16',
                'kewarganegaraan_saksi'     => 'required|string|max:100',
                'ktp_saksi'                 => 'required|file|mimes:jpeg,jpg,png|max:5120',

                // Data Validasi
                'kk_hubungan'               => 'required|file|mimes:pdf|max:5120',
                'hubungan_pemohon'          => 'required|string|max:500',
            ],[
                // Error Data Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error Data Pemohon

                // Error Data Akta Kelahiran
                'nama_lengkap.required'             => 'Nama Lengkap wajib diisi',
                'nik.required'                      => 'NIK wajib diisi',
                'nik.size'                          => 'NIK harus 16 digit',
                'nik.unique'                        => 'NIK sudah terdaftar',
                'jenis_kelamin.required'            => 'Jenis Kelamin wajib diisi',
                'tempat_lahir.required'             => 'Tempat lahir wajib diisi',
                'tanggal_lahir.required'            => 'Tanggal Lahir wajib diisi',
                'nama_ayah.required'                => 'Nama Ayah wajib diisi',
                'nama_ibu.required'                 => 'Nama Ibu wajib diisi',
                'anak_ke.required'                  => 'Anda anak ke berapa ?',
                'no_kk.required'                    => 'No KK wajib diisi',
                'no_kk.size'                        => 'No Kartu Keluarga harus 16 digit',
                'no_kk.unique'                      => 'No Kartu Keluarga sudah terdaftar',
                'kewarganegaraan.required'          => 'Kewarganegaraan wajib diisi',
                'dokumen_kelahiran.required'        => 'Sertakan dokumen anda !',
                'kartu_keluarga_kelahiran.required' => 'Sertakan dokumen anda !',
                // End Error Data Akta Kelahiran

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

            // Tanda Tangan Pemohon
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik_pemohon . '_signature');

            // Foto Selfie Pemohon
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // Upload Files
            $kkHubungan = $this->uploadFile($request, 'kk_hubungan', 'kk_hubungan', $request->nik_pemohon);
            $dokumenKelahiran = $this->uploadFile($request, 'dokumen_kelahiran', 'dokumen_kelahiran', $request->nik_pemohon);
            $dokumenKKKelahiran = $this->uploadFile($request, 'kartu_keluarga_kelahiran', 'kartu_keluarga_kelahiran', $request->nik_pemohon);
            $ktpPemohon = $this->uploadFile($request, 'ktp_pemohon', 'ktp_pemohon', $request->nik_pemohon, ['jpeg', 'jpg', 'png']);
            $ktpSaksi = $this->uploadFile($request, 'ktp_saksi', 'ktp_saksi', $request->nik_pemohon, ['jpeg', 'jpg', 'png']);

            // Simpan Data Pemohon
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

            // Simpan Data Saksi
            $data_saksi = DataSaksi::create([
                'nama_lengkap_saksi'    => $request->nama_lengkap_saksi,
                'no_nik_saksi'          => $request->no_nik_saksi,
                'kewarganegaraan_saksi' => $request->kewarganegaraan_saksi,
                'ktp_saksi'             => $ktpSaksi,
            ]);

            Log::info('Data saksi berhasil disimpan dengan ID: ' . $data_saksi->id);

            // Simpan Data Validasi
            $data_validasi = DataValidasi::create([
                'kk_hubungan'       => $kkHubungan,
                'hubungan_pemohon'  => $request->hubungan_pemohon,
            ]);

            Log::info('Data Akta Validasi berhasil disimpan dengan ID: ' . $data_validasi->id);

            // Simpan Data Akta Kelahiran
            $akta_kelahiran = AktaKelahiran::create([
                'data_pemohon_id'           => $data_pemohon->id,
                'data_saksi_id'             => $data_saksi->id,
                'data_validasi_id'          => $data_validasi->id,
                'nama_lengkap'              => $request->nama_lengkap,
                'jenis_kelamin'             => $request->jenis_kelamin,
                'tempat_lahir'              => $request->tempat_lahir,
                'tanggal_lahir'             => $request->tanggal_lahir,
                'nama_ayah'                 => $request->nama_ayah,
                'nama_ibu'                  => $request->nama_ibu,
                'anak_ke'                   => $request->anak_ke,
                'nik'                       => $request->nik,
                'no_kk'                     => $request->no_kk,
                'kewarganegaraan'           => $request->kewarganegaraan,
                'dokumen_kelahiran'         => $dokumenKelahiran,
                'kartu_keluarga_kelahiran'  => $dokumenKKKelahiran,
            ]);

            Log::info('Data Akta Kelahiran berhasil disimpan dengan ID: ' . $akta_kelahiran->id);

            // Simpan Log
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $akta_kelahiran->id,
                'documentable_type' => 'App\Models\AktaKelahiran',
                'nama_permohonan'   => 'Akta Kelahiran',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Akta Kelahiran berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Akta Kelahiran: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Helper method untuk upload file
     */
    private function uploadFile($request, $fieldName, $folder, $prefix, $allowedExtensions = ['pdf'])
    {
        if (!$request->hasFile($fieldName)) {
            return null;
        }

        $file = $request->file($fieldName);
        $extension = $file->getClientOriginalExtension();

        if (!in_array(strtolower($extension), $allowedExtensions)) {
            throw new \Exception("Format file {$fieldName} tidak valid. Hanya boleh: " . implode(', ', $allowedExtensions));
        }

        $filename = $prefix . '_' . time() . '.' . $extension;
        $path = $file->storeAs($folder, $filename, 'public');

        Log::info("File {$fieldName} berhasil disimpan: " . $path);

        return $path;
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

        return view('smart-governance.sisduk.AktaKelahiran.tampil', compact(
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
        return view('smart-governance.sisduk.AktaKelahiran.syarat');
    }

    public function preview()
    {
        return view('smart-governance.sisduk.AktaKelahiran.preview');
    }
}
