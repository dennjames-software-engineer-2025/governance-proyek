<?php

namespace App\Http\Controllers;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\GelarAkademis;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class GelarAkademisController extends Controller
{
    public function syarat()
    {
        return view('smart-governance.sisduk.GelarAkademis.syarat');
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

        return view('smart-governance.sisduk.GelarAkademis.tampil', compact(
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

                // Pengajuan Gelar Akademis
                'gelar_dokumen'             => 'required|string|max:255',
                'tingkat_gelar'             => 'required|string|max:255',
                'nama_gelar_akademis'       => 'required|string|max:255',
                'nama_perguruan_tinggi'     => 'required|string|max:255',
                'nomor_tanggal'             => 'required|string|max:255',
                'tanggal_pengesahan'        => 'required|date|max:255',
                'nama_pejabat_pengesahan'   => 'required|string|max:255',
                'gelar_yang_dikeluarkan'    => 'required|string|max:255',
                'dokumen_gelar_akademis'    => 'required|file|mimes:pdf|max:5120',
            ], [
                // Error KTP Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error KTP Pemohon
                
                // Error Dokumen Gelar Akademis
                'gelar_dokumen.required'    => 'Masukkan Gelar',
                'tingkat_gelar.required'    => 'Masukkan Tingkat Gelar',
                'nama_gelar_akademis.required'  => 'Masukkan Nama Gelar Akademis',
                'nama_perguruan_tinggi.required'    => 'Masukkan Nama Perguruan Tinggi',
                'nomor_tanggal.required'    => 'Masukkan Nomor Tanggal',
                'tanggal_pengesahan.required'   => 'Masukkan Tanggal Pengesahan',
                'nama_pejabat_pengesahan.required'  => 'Masukkan Nama Pejabat Pengesah',
                'gelar_yang_dikeluarkan.required'   => 'Masukkan Nama Gelar Yang Dikeluarkan',
                'dokumen_gelar_akademis.required'    => 'Sertakan Dokumen Gelar',
                // End Error Dokumen Gelar Akademis
            ]);

            Log::info('Validasi Gelar Akademis berhasil');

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
                Log::info('KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon

            // Dokumen Gelar Akademis
            $dokumenGelarAkademis = null;
            if ($request->hasFile('dokumen_gelar_akademis')) {
                $file = $request->file('dokumen_gelar_akademis');
                $filename = $request->nik_pemohon . '.pdf';
                $dokumenGelarAkademis = $file->storeAs('dokumen_gelar_akademis', $filename, 'public');
                Log::info('KTP Pemohon berhasil disimpan: ' . $dokumenGelarAkademis);
            }
            // End Dokumen Gelar Akademis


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

            // Ekspor Pengajuan Gelar Akademis
            $gelar_akademis = GelarAkademis::create([
                'data_pemohon_id'           => $data_pemohon->id,
                'gelar_dokumen'             => $request->gelar_dokumen,
                'tingkat_gelar'             => $request->tingkat_gelar,
                'nama_gelar_akademis'       => $request->nama_gelar_akademis,
                'nama_perguruan_tinggi'     => $request->nama_perguruan_tinggi,
                'nomor_tanggal'             => $request->nomor_tanggal,
                'tanggal_pengesahan'        => $request->tanggal_pengesahan,
                'nama_pejabat_pengesahan'   => $request->nama_pejabat_pengesahan,
                'gelar_yang_dikeluarkan'    => $request->gelar_yang_dikeluarkan,
                'dokumen_gelar_akademis'    => $dokumenGelarAkademis
            ]);

            Log::info('Pengajuan Gelar Akademis berhasil disimpan dengan ID: ' . $gelar_akademis->id);
            // End Ekspor Pengajuan Gelar Akademis

            // Ekspor Data ke Log SISDUK
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $gelar_akademis->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\GelarAkademis',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Pengajuan Gelar Akademis',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Pengajuan Gelar Akademis berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Gelar Akademis: ' . $e->getMessage());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    private function saveBase64Image($base64Data, $folder, $filePrefix)
    {
        try {
            // Ekstrak Dokumen setelah Validasi
            if (strpos($base64Data, ',') !== false) {
                $base64Data = explode(',', $base64Data)[1];
            }

            // Decode base64 data
            $imageData = base64_decode($base64Data);

            // Generate nama file unik
            $filename = $filePrefix . '_' . Str::random(10) . '.png';

            // Memastikan bahwa folder sudah ada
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
