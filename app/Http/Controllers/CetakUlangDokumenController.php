<?php

namespace App\Http\Controllers;

use App\Models\LogSisduk;
use App\Models\DataPemohon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\CetakUlangDokumen;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CetakUlangDokumenController extends Controller
{
    public function syarat()
    {
        return view('smart-governance.sisduk.CetakUlangDokumenKependudukan.syarat');
    }

    public function preview()
    {
        return view('smart-governance.sisduk.CetakUlangDokumenKependudukan.preview');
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

        return view('smart-governance.sisduk.CetakUlangDokumenKependudukan.tampil', compact(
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
            // PERBAIKAN: Validasi yang diperbaiki
            $validated = $request->validate([
                // Data Pemohon
                'nama_lengkap_pemohon'      => 'required|string|max:255',
                'jenis_kelamin_pemohon'     => 'required|in:Laki-laki,Perempuan',
                'no_kk_pemohon'             => 'required|string|max:16',
                'nik_pemohon'               => 'required|string|max:16',
                'no_telepon_pemohon'        => 'required|string|max:20',
                'kewarganegaraan_pemohon'   => 'required|string|max:100',
                'asal_desa_pemohon'         => 'required|string|max:100',
                'provinsi'                  => 'required|string|max:100',
                'kabupaten'                 => 'required|string|max:100',
                'kecamatan'                 => 'required|string|max:100',
                'tanda_tangan_digital'      => 'required|string',
                'foto_selfie'               => 'required|string',
                'ktp_pemohon'               => 'required|file|mimes:jpeg,jpg,png|max:5120',

                // Data Cetak Ulang Dokumen - PERBAIKAN: Hapus duplikasi
                'dokumen_cetak_ulang'       => [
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
            ], [
                'dokumen_cetak_ulang.required' => 'Sertakan Dokumen yang ingin dicetak Ulang'
            ]);

            Log::info('Validasi Dokumen Cetak Ulang berhasil');

            // Tanda Tangan Pemohon
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik_pemohon . '_signature');

            // Foto Selfie
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');

            Log::info('Tanda Tangan dan Foto Selfie Pemohon berhasil disimpan');

            // KTP Pemohon - PERBAIKAN: Tambahkan validasi file
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');

                // Validasi file
                if ($file->isValid()) {
                    $filename = $request->nik_pemohon . '_' . time() . '.' . $file->getClientOriginalExtension();
                    $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                    Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
                } else {
                    throw new \Exception('File KTP tidak valid');
                }
            }

            // Ekspor Data Pemohon
            $data_pemohon = DataPemohon::create([
                'user_id'                   => Auth::id(),
                'nama_lengkap_pemohon'      => $validated['nama_lengkap_pemohon'],
                'jenis_kelamin_pemohon'     => $validated['jenis_kelamin_pemohon'],
                'no_kk_pemohon'             => $validated['no_kk_pemohon'],
                'nik_pemohon'               => $validated['nik_pemohon'],
                'no_telepon_pemohon'        => $validated['no_telepon_pemohon'],
                'kewarganegaraan_pemohon'   => $validated['kewarganegaraan_pemohon'],
                'asal_desa_pemohon'         => $validated['asal_desa_pemohon'],
                'provinsi'                  => $validated['provinsi'],
                'kabupaten'                 => $validated['kabupaten'],
                'kecamatan'                 => $validated['kecamatan'],
                'tanda_tangan_digital'      => $signatureFilename,
                'foto_selfie'               => $selfieFilename,
                'ktp_pemohon'               => $ktpPemohon,
            ]);

            Log::info('Data pemohon berhasil disimpan dengan ID: ' . $data_pemohon->id);

            // Ekspor Dokumen Cetak Ulang
            $cetak_ulang_dokumens = CetakUlangDokumen::create([
                'data_pemohon_id'       => $data_pemohon->id,
                'dokumen_cetak_ulang'   => $validated['dokumen_cetak_ulang'],
            ]);

            Log::info('Dokumen Cetak Ulang berhasil disimpan dengan ID: ' . $cetak_ulang_dokumens->id);

            // Ekspor Data ke Log SISDUK
            $log = LogSisduk::create([
                'user_id'           => Auth::id(),
                'data_pemohon_id'   => $data_pemohon->id,
                'documentable_id'   => $cetak_ulang_dokumens->id,
                'documentable_type' => 'App\Models\CetakUlangDokumen',
                'nama_permohonan'   => 'Cetak Ulang Dokumen',
                'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                'status'            => 'Proses',
                'aksi'              => null,
                'respon'            => null,
            ]);

            Log::info('Data LogSisduk berhasil disimpan dengan ID: ' . $log->id);

            return redirect()->route('log.sisduk.index')->with('success', 'Permohonan Cetak Ulang Dokumen berhasil diajukan');
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Validation Error: ', $e->errors());
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Cetak Ulang Dokumen: ' . $e->getMessage());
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
