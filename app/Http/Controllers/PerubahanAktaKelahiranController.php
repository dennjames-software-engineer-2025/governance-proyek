<?php

namespace App\Http\Controllers;

use App\Models\DataSaksi;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use App\Models\DataValidasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\PerubahanAktaKelahiran;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class PerubahanAktaKelahiranController extends Controller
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

                // Data Perubahan Akta Kelahiran
                'alasan_perubahan'  => 'required|string|max:255', 
                'kartu_keluarga'    => 'required|file|mimes:pdf|max:5120',
                'ktp_asli'          => 'required|file|mimes:jpeg,jpg,png|max:5120',
                'ijazah'            => 'required|file|mimes:pdf|max:5120',
                'akta_kelahiran'    => 'required|file|mimes:pdf|max:5120',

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

                // Error Data Perubahan Akta Kelahiran
                'alasan_perubahan.required' => 'Jelaskan Alasan Perubahan',
                'kartu_keluarga.required'   => 'Sertakan Dokumen Kartu Keluarga',
                'ktp_asli.required' => 'Sertakan Dokumen KTP',
                'ijazah.required'   => 'Sertakan Dokumen Ijazah',
                'akta_kelahiran.required'   => 'Sertakan Dokumen Akta Kelahiran',
                // End Error Data Perubahan Akta Kelahiran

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
            // End Tanda Tangan Pemohon
            
            // Foto Selfie Pemohon
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');
            // End Foto Selfie Pemohon

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // KTP Pemohon - Data Pemohon
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon - Data Pemohon

            // Dokumen Akta Kelahiran - Perubahan Akta Kelahiran 
            $aktaKelahiran = null;
            if ($request->hasFile('akta_kelahiran')) {
                $file = $request->file('akta_kelahiran');
                $filename = $request->nik_pemohon . '.pdf';
                $aktaKelahiran = $file->storeAs('akta_kelahiran', $filename, 'public');
                Log::info('Dokumen Akta Kelahiran berhasil disimpan: ' . $aktaKelahiran);
            }
            // End Dokumen Akta Kelahiran - Perubahan Akta Kelahiran 

            // Kartu Keluarga - Perubahan Akta Kelahiran 
            $kartuKeluarga = null;
            if ($request->hasFile('kartu_keluarga')) {
                $file = $request->file('kartu_keluarga');
                $filename = $request->nik_pemohon . '.pdf';
                $kartuKeluarga = $file->storeAs('kartu_keluarga', $filename, 'public');
                Log::info('Dokumen Akta Keluarga berhasil disimpan: ' . $kartuKeluarga);
            }
            // End Kartu Keluarga - Perubahan Akta Kelahiran 

            // Kartu Keluarga Hubungan - Data Validasi
            $kkHubungan = null;
            if ($request->hasFile('kk_hubungan')) {
                $file = $request->file('kk_hubungan');
                $filename = $request->nik_pemohon . '.pdf';
                $kkHubungan = $file->storeAs('kk_hubungan', $filename, 'public');
                Log::info('Dokumen Kartu Keluarga Hubungan berhasil disimpan: ' . $kkHubungan);
            }
            // End Kartu Keluarga Hubungan - Data Validasi

            // KTP Asli - Perubahan Akta Kelahiran 
            $ktpAsli = null;
            if ($request->hasFile('ktp_asli')) {
                $file = $request->file('ktp_asli');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpAsli = $file->storeAs('ktp_asli', $filename, 'public');
                Log::info('Dokumen KTP berhasil disimpan: ' . $ktpAsli);
            }
            // End KTP Asli - Perubahan Akta Kelahiran 

            // Dokumen Ijazah - Perubahan Akta Kelahiran 
            $ijazah = null;
            if ($request->hasFile('ktp_saksi')) {
                $file = $request->file('ktp_saksi');
                $filename = $request->nik_pemohon . '.pdf';
                $ijazah = $file->storeAs('ktp_saksi', $filename, 'public');
                Log::info('Dokumen Ijazah berhasil disimpan: ' . $ijazah);
            }
            // End Dokumen Ijazah - Perubahan Akta Kelahiran 

            // KTP Saksi - Data Validasi 
            $ktpSaksi = null;
            if ($request->hasFile('ktp_saksi')) {
                $file = $request->file('ktp_saksi');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpSaksi = $file->storeAs('ktp_saksi', $filename, 'public');
                Log::info('Dokumen KTP Saksi berhasil disimpan: ' . $ktpSaksi);
            }
            // End KTP Saksi - Data Validasi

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

            Log::info('Data pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);
            // End Data Pemohon

            // Simpan Data Saksi
            $data_saksi = DataSaksi::create([
                'nama_lengkap_saksi'    => $request->nama_lengkap_saksi,
                'no_nik_saksi'          => $request->no_nik_saksi,
                'kewarganegaraan_saksi' => $request->kewarganegaraan_saksi,
                'ktp_saksi'             => $ktpSaksi
            ]);

            Log::info('Data saksi berhasil disimpan dengan ID: ' . $data_saksi->id);
            // End Data Saksi

            // Simpan Data Validasi
            $data_validasi = DataValidasi::create([
                'kk_hubungan'       => $kkHubungan,
                'hubungan_pemohon'  => $request->hubungan_pemohon,
            ]);

            Log::info('Data Akta Validasi berhasil disimpan dengan ID: ' . $data_validasi->id);
            // End Data Validasi
            
            // Simpan Data Perubahan Akta Kelahiran
            $perubahanAktaKelahiran = PerubahanAktaKelahiran::create([
                'data_pemohon_id'   => $data_pemohon->id,
                'data_saksi_id'     => $data_saksi->id,
                'data_validasi_id'  => $data_validasi->id,
                'alasan_perubahan'  => $request->alasan_perubahan, 
                'kartu_keluarga'    => $kartuKeluarga,
                'ktp_asli'          => $ktpAsli,
                'ijazah'            => $ijazah,
                'akta_kelahiran'    => $aktaKelahiran,
            ]);

            Log::info('Data perubahan akta kelahiran berhasil disimpan dengan ID: ' . $perubahanAktaKelahiran->id);
            // End Data Perubahan Akta Kelahiran

            // Simpan log
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $perubahanAktaKelahiran->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\PerubahanAktaKelahiran',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Perubahan Akta Kelahiran',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Perubahan Akta Kelahiran berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Perubahan Akta Kelahiran: ' . $e->getMessage());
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

        return view('smart-governance.sisduk.PerubahanAktaKelahiran.tampil', compact(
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
        return view('smart-governance.sisduk.PerubahanAktaKelahiran.syarat');
    }
}

