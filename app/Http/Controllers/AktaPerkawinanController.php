<?php

namespace App\Http\Controllers;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use App\Models\DataValidasi;
use Illuminate\Http\Request;
use App\Models\AktaPerkawinan;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AktaPerkawinanController extends Controller
{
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

                //Data Akta Perkawinan
                'nama_suami'        => 'required|string|max:255',
                'no_ktp_suami'      => 'required|string',
                'no_kk_suami'       => 'required|string',
                'nama_istri'        => 'required|string|max:255',
                'no_ktp_istri'      => 'required|string',
                'no_kk_istri'       => 'required|string',
                'tempat_menikah'    => 'required|string',
                'tanggal_menikah'   => 'required|date',
                'dokumen_pernikahan'   => 'required|file|mimes:pdf|max:5120',
                'ktp_suami'   => 'required|file|mimes:jpeg,jpg,png|max:5120',
                'ktp_istri'   => 'required|file|mimes:jpeg,jpg,png|max:5120',
                'kk_suami_istri'   => 'required|file|mimes:pdf|max:5120',

                // Data Saksi
                'nama_lengkap_saksi'        => 'required|string|max:255',
                'no_nik_saksi'              => 'required|string|max:16',
                'kewarganegaraan_saksi'     => 'required|string|max:100',
                'ktp_saksi'                 => 'required|file|mimes:jpeg,jpg,png|max:5120',

                // Data Validasi
                'kk_hubungan'       => 'required|file|mimes:pdf|max:5120',
                'hubungan_pemohon'  => 'required|string',
            ], [
                // Error Data Akta Perkawinan 
                'nama_suami.required'   => 'Masukkan nama Suami Anda',
                'no_ktp_suami.required' => 'Masukkan no KTP Suami',
                'no_kk_suami.required'  => 'Masukkan no KK Suami',
                'nama_istri.required'   => 'Masukkan nama Istri Anda',
                'no_ktp_istri.required' => 'Masukkan no KTP Istri',
                'no_kk_istri.required'  => 'Masukkan no KK Istri',
                'tanggal_menikah.required'  => 'Masukkan tanggal pernikahan',
                'tempat_menikah.required'   => 'Masukkan tempat pernikahan',
                'ktp_suami.required'    => 'Sertakan dokumen KTP Suami',
                'ktp_istri.required'    => 'Sertakan dokumen KTP Istri',
                'kk_suami_istri.required'   => 'Sertakan Dokumen Kartu Keluarga',
                // End Error Data Akta Perkawinan

                // Error Data Saksi
                'nama_lengkap_saksi.required'   => 'Nama Saksi wajib diisi',
                'no_nik_saksi.required'         => 'NIK Saksi wajib diisi',
                'no_nik_saksi.size'             => 'No NIK harus 16 digit',
                'no_nik_saksi.unique'           => 'No NIK sudah terdaftar',
                'kewarganegaraan_saksi.required'         => 'Kewarganegaraan Saksi wajib diisi',
                'ktp_saksi.required'                     => 'Sertakan KTP Saksi !',
                // End Error Data Saksi

                // Error Data Validasi
                'hubungan_pemohon.required'  => 'Jelaskan hubungan anda dengan Pemohon !',
                'kk_hubungan.required'       => 'Sertakan dokumen KK Anda',
                // End Error Data Validasi
            ]);

            Log::info('Validasi data berhasil');

            // Proses Tanda Tangan
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik . '_signature');
            
            // Proses Foto Selfie
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik . '_selfie');

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // Dokumen Menikah - Akta Perkawinan
            $dokumenMenikah = null;
            if ($request->hasFile('dokumen_pernikahan')) {
                $file = $request->file('dokumen_pernikahan');
                $filename = $request->nik_pemohon . '.pdf';
                $dokumenMenikah = $file->storeAs('dokumen_pernikahan', $filename, 'public');
                Log::info('Dokumen Pernikahan berhasil disimpan: ' . $dokumenMenikah);
            }
            // End Dokumen Menikah - Akta Perkawinan

            // KTP Pemohon - Data Pemohon
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon - Data Pemohon

            // KTP Suami - Akta Perkawinan
            $ktpSuami = null;
            if ($request->hasFile('ktp_suami')) {
                $file = $request->file('ktp_suami');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpSuami = $file->storeAs('ktp_suami', $filename, 'public');
                Log::info('Dokumen KTP Suami berhasil disimpan: ' . $ktpSuami);
            }
            // End KTP Suami - Akta Perkawinan

            // KTP Istri - Akta Perkawinan
            $ktpIstri = null;
            if ($request->hasFile('ktp_istri')) {
                $file = $request->file('ktp_istri');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpIstri = $file->storeAs('ktp_istri', $filename, 'public');
                Log::info('Dokumen KTP Istri berhasil disimpan: ' . $ktpIstri);
            }
            // End KTP Istri - Akta Perkawinan

            // Dokumen Kartu Keluarga Suami Istri - Akta Perkawinan
            $kkSuamiIstri = null;
            if ($request->hasFile('kk_suami_istri')) {
                $file = $request->file('kk_suami_istri');
                $filename = $request->nik_pemohon . '.pdf';
                $kkSuamiIstri = $file->storeAs('kk_suami_istri', $filename, 'public');
                Log::info('Dokumen KK Suami Istri berhasil disimpan: ' . $kkSuamiIstri);
            }
            // End Dokumen Kartu Keluarga Suami Istri - Akta Perkawinan

            // KTP Saksi - Data Saksi
            $ktpSaksi = null;
            if ($request->hasFile('ktp_saksi')) {
                $file = $request->file('ktp_saksi');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpSaksi = $file->storeAs('ktp_saksi', $filename, 'public');
                Log::info('Dokumen KTP Saksi berhasil disimpan: ' . $ktpSaksi);
            }
            // End KTP Saksi - Data Saksi

            // KK Hubungan - Data Validasi 
            $kkHubungan = null;
            if ($request->hasFile('kk_hubungan')) {
                $file = $request->file('kk_hubungan');
                $filename = $request->nik_pemohon . '.pdf';
                $kkHubungan = $file->storeAs('kk_hubungan', $filename, 'public');
                Log::info('Dokumen KK Hubungan berhasil disimpan: ' . $kkHubungan);
            }
            // End KK Hubungan - Data Validasi 

            // Ekspor ke DB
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

            $data_saksi = DataSaksi::create([
                'nama_lengkap_saksi'    => $request->nama_lengkap_saksi,
                'no_nik_saksi'          => $request->no_nik_saksi,
                'kewarganegaraan_saksi' => $request->kewarganegaraan_saksi,
                'ktp_saksi'             => $ktpSaksi,
            ]);

            Log::info('Data saksi berhasil disimpan dengan ID: ' . $data_saksi->id);

            $data_validasi = DataValidasi::create([
                'kk_hubungan'       => $kkHubungan,
                'hubungan_pemohon'  => $request->hubungan_pemohon,
            ]);

            Log::info('Data Akta Validasi berhasil disimpan dengan ID: ' . $data_validasi->id);

            $akta_perkawinan = AktaPerkawinan::create([
                'data_pemohon_id'   => $data_pemohon->id,
                'data_saksi_id'     => $data_saksi->id,
                'data_validasi_id'     => $data_validasi->id,
                'nama_suami'        => $request->nama_suami,
                'no_ktp_suami'      => $request->no_ktp_suami,
                'no_kk_suami'       => $request->no_kk_suami,
                'nama_istri'        => $request->nama_istri,
                'no_ktp_istri'      => $request->no_ktp_istri,
                'no_kk_istri'       => $request->no_kk_istri,
                'tempat_menikah'    => $request->tempat_menikah,
                'tanggal_menikah'   => $request->tanggal_menikah,
                'dokumen_pernikahan'   => $dokumenMenikah, 
                'ktp_suami'         => $ktpSuami,
                'ktp_istri'         => $ktpIstri,
                'kk_suami_istri'    => $kkSuamiIstri
            ]);

            Log::info('Data Akta Perkawinan berhasil disimpan dengan ID: ' . $akta_perkawinan->id);

            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $akta_perkawinan->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\AktaPerkawinan',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Akta Perkawinan',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Akta Perkawinan berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Akta Perkawinan: ' . $e->getMessage());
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

        return view('smart-governance.sisduk.AktaPerkawinan.tampil', compact(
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
        return view('smart-governance.sisduk.AktaPerkawinan.syarat');
    }

}