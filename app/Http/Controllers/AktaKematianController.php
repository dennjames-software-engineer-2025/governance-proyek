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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AktaKematianController extends Controller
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

                //Data Akta Kematian
                'nama_almarhum'              => 'required|string|max:255',
                'jenis_kelamin_almarhum'     => 'required|in:Laki-laki,Perempuan',
                'alasan_kematian'            => 'required|string',
                'tanggal_kematian'           => 'required|date',
                'tempat_kematian'            => 'required|string',
                'anak_ke'                    => 'required|integer',
                'nik'                        => 'required|string',
                'no_kk'                      => 'required|string',
                'kewarganegaraan'            => 'required|string',
                'dokumen_kematian'           => 'required|file|mimes:pdf|max:5120',
                'kk_almarhum'               => 'required|file|mimes:pdf|max:5120',
                'ktp_almarhum'              => 'required|file|mimes:jpeg,jpg,png|max:5120',

                // Data Saksi
                'nama_lengkap_saksi'        => 'required|string|max:255',
                'no_nik_saksi'              => 'required|string|max:16',
                'kewarganegaraan_saksi'     => 'required|string|max:100',
                'ktp_saksi'                 => 'required|file|mimes:jpeg,jpg,png|max:5120', 

                // Data Validasi
                'kk_hubungan'       => 'required|file|mimes:pdf|max:5120',
                'hubungan_pemohon'  => 'required|string',
            ],[
                // Error Data Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error Data Pemohon

                // Error Data Akta Kematian 
                'nama_almarhum.required'            => 'Nama Almarhum tidak boleh kosong',
                'jenis_kelamin_almarhum.required'   => 'Jenis Kelamin tidak boleh kosong',
                'alasan_kematian.required'          => 'Jelaskan alasan kematian',
                'tanggal_kematian.required'         => 'Isi tanggal kematian',
                'tempat_kematian.required'          => 'Dimana tempat kematian almarhum ?',
                'anak_ke.required'                  => 'Almarhum anak ke berapa ?',
                'nik.required'                      => 'NIK wajib diisi',
                'nik.size'                          => 'NIK harus 16 digit',
                'nik.unique'                        => 'NIK sudah terdaftar',
                'no_kk.required'                    => 'No KK wajib diisi',
                'no_kk.size'                        => 'No KK harus 16 digit',
                'no_kk.unique'                      => 'No KK sudah terdaftar',
                'kewarganegaraan.required'          => 'Apa kewarganegaraan Almarhum ?',
                'dokumen_kematian.required'         => 'Sertakan dokumen kematian Almarhum',
                'kk_almarhum.required'              => 'Sertakan Kartu Keluarga Almarhum',
                'ktp_almarhum.required'             => 'Sertakan KTP Almarhum',
                // End Error Data Akta Kematian

                // Error Data Saksi
                'nama_lengkap_saksi.required'   => 'Nama Saksi wajib diisi',
                'no_nik_saksi.required'         => 'NIK Saksi wajib diisi',
                'no_nik_saksi.size'             => 'No NIK harus 16 digit',
                'no_nik_saksi.unique'           => 'No NIK sudah terdaftar',
                'kewarganegaraan_saksi.required' => 'Kewarganegaraan Saksi wajib diisi',
                'ktp_saksi.required'            => 'Sertakan KTP Saksi !',
                // End Error Data Saksi

                // Error Data Validasi
                'hubungan_pemohon.required'  => 'Jelaskan hubungan anda dengan Pemohon !',
                'kk_hubungan.required'       => 'Sertakan dokumen KK Anda',
                // End Error Data Validasi
            ]);

            Log::info('Validasi data berhasil');

            // PERBAIKAN: Tambahkan pengecekan data base64
            if (empty($request->tanda_tangan_digital) || $request->tanda_tangan_digital === 'data:,') {
                return back()->with('error', 'Tanda tangan digital harus diisi')->withInput();
            }

            if (empty($request->foto_selfie) || $request->foto_selfie === 'data:,') {
                return back()->with('error', 'Foto selfie harus diambil')->withInput();
            }

            // Proses Tanda Tangan
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik_pemohon . '_signature');
            // End Proses Tanda Tangan
            
            // Proses Foto Selfie
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');
            // End Proses Foto Selfie

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // PERBAIKAN: File Upload dengan nama yang unik dan ekstensi yang benar
            
            // Dokumen Kematian - Akta Kematian (PDF)
            $dokumenKematian = null;
            if ($request->hasFile('dokumen_kematian')) {
                $file = $request->file('dokumen_kematian');
                $filename = time() . '_dokumen_kematian_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $dokumenKematian = $file->storeAs('dokumen_kematian', $filename, 'public');
                Log::info('Dokumen Kematian berhasil disimpan: ' . $dokumenKematian);
            }

            // KK Almarhum - Akta Kematian (PDF)
            $kkAlmarhum = null;
            if ($request->hasFile('kk_almarhum')) {
                $file = $request->file('kk_almarhum');
                $filename = time() . '_kk_almarhum_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $kkAlmarhum = $file->storeAs('kk_almarhum', $filename, 'public');
                Log::info('Dokumen Kartu Keluarga berhasil disimpan: ' . $kkAlmarhum);
            }
            
            // KTP Almarhum - Akta Kematian (Image)
            $ktpAlmarhum = null;
            if ($request->hasFile('ktp_almarhum')) {
                $file = $request->file('ktp_almarhum');
                $filename = time() . '_ktp_almarhum_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $ktpAlmarhum = $file->storeAs('ktp_almarhum', $filename, 'public');
                Log::info('Dokumen KTP Almarhum berhasil disimpan: ' . $ktpAlmarhum);
            }

            // KK Hubungan - Data Validasi (PDF)
            $kkHubungan = null;
            if ($request->hasFile('kk_hubungan')) {
                $file = $request->file('kk_hubungan');
                $filename = time() . '_kk_hubungan_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $kkHubungan = $file->storeAs('kk_hubungan', $filename, 'public');
                Log::info('Dokumen KK Hubungan berhasil disimpan: ' . $kkHubungan);
            }
 
            // KTP Pemohon - Data Pemohon (Image)
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = time() . '_ktp_pemohon_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }

            // KTP Saksi - Data Saksi (Image)
            $ktpSaksi = null;
            if ($request->hasFile('ktp_saksi')) {
                $file = $request->file('ktp_saksi');
                $filename = time() . '_ktp_saksi_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $ktpSaksi = $file->storeAs('ktp_saksi', $filename, 'public');
                Log::info('Dokumen KTP Saksi berhasil disimpan: ' . $ktpSaksi);
            }

            // PERBAIKAN: Gunakan DB transaction untuk memastikan konsistensi data
            DB::beginTransaction();

            try {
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

                Log::info('Data Pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);

                // Ekspor ke DB - Data Saksi
                $data_saksi = DataSaksi::create([
                    'nama_lengkap_saksi'    => $request->nama_lengkap_saksi,
                    'no_nik_saksi'          => $request->no_nik_saksi,
                    'kewarganegaraan_saksi' => $request->kewarganegaraan_saksi,
                    'ktp_saksi'             => $ktpSaksi,
                ]);

                Log::info('Data Saksi berhasil disimpan dengan ID: ' . $data_saksi->id);

                // Ekspor ke DB - Data Validasi
                $data_validasi = DataValidasi::create([
                    'kk_hubungan'       => $kkHubungan,
                    'hubungan_pemohon'  => $request->hubungan_pemohon,
                ]);

                Log::info('Data Akta Validasi berhasil disimpan dengan ID: ' . $data_validasi->id);

                // Ekspor ke DB - Akta Kematian
                $akta_kematian = AktaKematian::create([
                    'data_pemohon_id'           => $data_pemohon->id,
                    'data_saksi_id'             => $data_saksi->id,
                    'data_validasi_id'          => $data_validasi->id,
                    'nama_almarhum'             => $request->nama_almarhum,
                    'jenis_kelamin_almarhum'    => $request->jenis_kelamin_almarhum,
                    'alasan_kematian'           => $request->alasan_kematian,
                    'tanggal_kematian'          => $request->tanggal_kematian,
                    'tempat_kematian'           => $request->tempat_kematian,
                    'anak_ke'                   => $request->anak_ke,
                    'nik'                       => $request->nik,
                    'no_kk'                     => $request->no_kk,
                    'kewarganegaraan'           => $request->kewarganegaraan,
                    'hubungan_pemohon'          => $request->hubungan_pemohon,
                    'dokumen_kematian'          => $dokumenKematian,
                    'kk_almarhum'               => $kkAlmarhum,
                    'ktp_almarhum'              => $ktpAlmarhum,
                ]);

                Log::info('Data Akta Kematian berhasil disimpan dengan ID: ' . $akta_kematian->id);

                // Ekspor ke DB - Log
                $log = LogSisduk::create([
                    'user_id'           => Auth::id(),
                    'data_pemohon_id'   => $data_pemohon->id,
                    'documentable_id'   => $akta_kematian->id,
                    'documentable_type' => 'App\Models\AktaKematian',
                    'nama_permohonan'   => 'Akta Kematian',
                    'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                    'status'            => 'Proses',
                    'aksi'              => null,
                    'respon'            => null,
                ]);

                Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

                // Commit transaction jika semua berhasil
                DB::commit();

                return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Akta Kematian berhasil diajukan');
            } catch (\Exception $e) {
                // Rollback jika ada error
                DB::rollBack();
                Log::error('Error saat menyimpan ke database: ' . $e->getMessage());
                throw $e;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Akta Kematian: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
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

        return view ('smart-governance.sisduk.AktaKematian.tampil', compact(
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
        return view('smart-governance.sisduk.AktaKematian.syarat');
    }

    public function preview()
    {
        return view('smart-governance.sisduk.AktaKematian.preview');
    }
}