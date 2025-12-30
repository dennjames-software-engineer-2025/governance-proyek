<?php

namespace App\Http\Controllers;

use App\Models\Legalisir;
use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Support\Str;
use App\Models\DataValidasi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LegalisirController extends Controller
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
                // End Data Pemohon

                // Data Validasi
                'kk_hubungan'       => 'required|file|mimes:pdf|max:5120',
                'hubungan_pemohon'  => 'required|string',
                // Data Validasi

                // Data Legalisir
                'tipe_dokumen_legalisir' => [
                    'required',
                    Rule::in([
                        'Akta Kelahiran',
                        'Akta Kematian',
                        'Akta Perceraian',
                        'Akta Perkawinan',
                        'Kartu Keluarga',
                        'Kartu Tanda Penduduk',
                    ]),
                ],
                'dokumen_kependudukan_legalisir' => 'required|file|mimes:pdf|max:5120',
            ],[
                // Error Legalisir
                'tipe_dokumen_legalisir.required'    => 'Masukkan Tipe Dokumen Legalisir',
                'dokumen_kependudukan_legalisir.required'    => 'Sertakan Dokumen Kependudukan Anda',
                // End Error Legalisir

                // Error Data Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error Data Pemohon
            ]);

            Log::info('Validasi data berhasil');
            // End Data Legalisir

            // Process digital signature
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik . '_signature');

            // Process selfie photo
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik . '_selfie');

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // Process dokumen kependudukan legalisir PDF file
            $dokumenKependudukanLegalisir = null;
            if ($request->hasFile('dokumen_kependudukan_legalisir')) {
                $file = $request->file('dokumen_kependudukan_legalisir');
                $filename = $request->nik_pemohon . '.pdf';
                $dokumenKependudukanLegalisir = $file->storeAs('dokumen_kependudukan_legalisir', $filename, 'public');
                Log::info('Dokumen Kependudukan Legalisir berhasil disimpan: ' . $dokumenKependudukanLegalisir);
            }
            // End Dokumen Kependudukan Legalisir

            // KK Hubungan - Data Validasi
            $kkHubungan = null;
            if ($request->hasFile('kk_hubungan')) {
                $file = $request->file('kk_hubungan');
                $filename = $request->nik_pemohon . '.pdf';
                $kkHubungan = $file->storeAs('kk_hubungan', $filename, 'public');
                Log::info('Dokumen kelahiran berhasil disimpan: ' . $kkHubungan);
            }
            // KK Hubungan - Data Validasi

            // Process KTP Pemohon file
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = $request->nik_pemohon . '.pdf';
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Saksi berhasil disimpan: ' . $ktpPemohon);
            }
            // End KTP Pemohon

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

            // Simpan Data Validasi
            $data_validasi = DataValidasi::create([
                'kk_hubungan'       => $kkHubungan,
                'hubungan_pemohon'  => $request->hubungan_pemohon,
            ]);

            Log::info('Data Akta Validasi berhasil disimpan dengan ID: ' . $data_validasi->id);
            // End Data Validasi

            $Legalisir = Legalisir::create([
                'data_pemohon_id'                   => $data_pemohon->id,
                'data_validasi_id'     => $data_validasi->id,
                'tipe_dokumen_legalisir'            => $request->tipe_dokumen_legalisir,
                'dokumen_kependudukan_legalisir'    => $dokumenKependudukanLegalisir
            ]);

            Log::info('Data Legalisir berhasil disimpan dengan ID: ' . $Legalisir->id);

            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $Legalisir->id,  // ID dari dokumen yang disimpan
                'documentable_type' => 'App\Models\Legalisir',  // Nama model lengkap dengan namespace
                'nama_permohonan'   => 'Legalisir',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Legalisir berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Legalisir: ' . $e->getMessage());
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
        return view('smart-governance.sisduk.Legalisir.syarat');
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

        return view('smart-governance.sisduk.Legalisir.tampil', compact(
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
