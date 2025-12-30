<?php

namespace App\Http\Controllers;

use App\Models\DataPemohon;
use App\Models\PengaduanDesa;
use App\Models\LogPedas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PengaduanDesaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function syarat()
    {
        return view('smart-governance.pengaduan.syarat');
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
        $kewarganegaraan        = $user->kewarganegaraan ?? 'Indonesia'; // Default Indonesia

        return view('smart-governance.pengaduan.form', compact(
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
            // Pastikan user sudah login
            if (!Auth::check()) {
                return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
            }

            // PERBAIKAN: Hapus user_id dari validasi karena bukan input dari form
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

                // Data Pengaduan Desa
                'judul_pengaduan'   => 'required|string|max:255',
                'isi_pengaduan'     => 'required|string',
                'dokumen_pengaduan' => 'nullable|file|mimes:pdf|max:5120',
                'foto_pengaduan'    => 'nullable|file|mimes:jpeg,jpg,png|max:5120',
            ],[
                // Error Data Pemohon
                'ktp_pemohon.required'  => 'Sertakan KTP Pemohon',
                // End Error Data Pemohon

                // Error Pengaduan Desa
                'judul_pengaduan.required'  => 'Masukkan Judul Pengaduan Anda',
                'isi_pengaduan.required'    => 'Masukkan Isi Pengaduan Anda',
                // End Error Pengaduan Desa
            ]);

            Log::info('Validasi data berhasil');

            // PERBAIKAN: Tambahkan pengecekan data base64
            if (empty($request->tanda_tangan_digital) || $request->tanda_tangan_digital === 'data:,') {
                return back()->with('error', 'Tanda tangan digital harus diisi')->withInput();
            }

            if (empty($request->foto_selfie) || $request->foto_selfie === 'data:,') {
                return back()->with('error', 'Foto selfie harus diambil')->withInput();
            }

            // Process digital signature
            $signatureData = $request->tanda_tangan_digital;
            $signatureFilename = $this->saveBase64Image($signatureData, 'signatures', $request->nik_pemohon . '_signature');

            // Process selfie photo
            $selfieData = $request->foto_selfie;
            $selfieFilename = $this->saveBase64Image($selfieData, 'selfies', $request->nik_pemohon . '_selfie');

            Log::info('Gambar signature dan selfie berhasil disimpan');

            // Process Dokumen Pengaduan PDF file
            $dokumenPengaduan = null;
            if ($request->hasFile('dokumen_pengaduan')) {
                $file = $request->file('dokumen_pengaduan');
                $filename = time() . '_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $dokumenPengaduan = $file->storeAs('dokumen_pengaduan', $filename, 'public');
                Log::info('Dokumen pengaduan berhasil disimpan: ' . $dokumenPengaduan);
            }

            // Process Foto Pengaduan
            $fotoPengaduan = null;
            if ($request->hasFile('foto_pengaduan')) {
                $file = $request->file('foto_pengaduan');
                $filename = time() . '_foto_pengaduan_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $fotoPengaduan = $file->storeAs('foto_pengaduan', $filename, 'public');
                Log::info('Foto pengaduan berhasil disimpan: ' . $fotoPengaduan);
            }

            // Process KTP Pemohon file
            $ktpPemohon = null;
            if ($request->hasFile('ktp_pemohon')) {
                $file = $request->file('ktp_pemohon');
                $filename = time() . '_ktp_pemohon_' . $request->nik_pemohon . '_' . $file->getClientOriginalName();
                $ktpPemohon = $file->storeAs('ktp_pemohon', $filename, 'public');
                Log::info('Dokumen KTP Pemohon berhasil disimpan: ' . $ktpPemohon);
            }

            // PERBAIKAN: Gunakan DB transaction untuk memastikan konsistensi data
            DB::beginTransaction();

            try {
                // Ekspor ke DB - Data Pemohon
                $data_pemohon = DataPemohon::create([
                    'user_id'                   => Auth::id(), // Langsung gunakan Auth::id()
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

                // Simpan Data Pengaduan Desa
                $pengaduan_desa = PengaduanDesa::create([
                    'data_pemohon_id'       => $data_pemohon->id,
                    'judul_pengaduan'       => $request->judul_pengaduan,
                    'isi_pengaduan'         => $request->isi_pengaduan,
                    'dokumen_pengaduan'     => $dokumenPengaduan,
                    'foto_pengaduan'        => $fotoPengaduan,
                ]);

                Log::info('Data Pengaduan Desa berhasil disimpan dengan ID: ' . $pengaduan_desa->id);

                // Simpan Log Pengaduan Desa
                $logPedas = LogPedas::create([
                    'data_pemohon_id'   => $data_pemohon->id,
                    'pengaduan_desa_id' => $pengaduan_desa->id,
                    'nama_pengaduan'    => 'Pengaduan Desa',
                    'nama_pemohon'      => $data_pemohon->nama_lengkap_pemohon,
                    'status'            => 'Proses',
                    'aksi'              => null,
                    'respon'            => null,
                    'foto_respon'       => null,
                    'dokumen_respon'    => null,
                ]);

                Log::info('Data Log Pengaduan Desa berhasil disimpan dengan ID: ' . $logPedas->id);

                // Commit transaction jika semua berhasil
                DB::commit();

                return redirect()->route('pengaduandesa.log')->with('success', 'Pengaduan Desa berhasil diajukan');
            } catch (\Exception $e) {
                // Rollback jika ada error
                DB::rollBack();
                Log::error('Error saat menyimpan ke database: ' . $e->getMessage());
                throw $e;
            }
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Error validasi: ' . json_encode($e->errors()));
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Error pada pengajuan Pengaduan Desa: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    public function log()
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = Auth::id();

        // Ambil data log milik user yang login dengan eager loading
        $PengaduanDesa = LogPedas::with(['PengaduanDesa', 'DataPemohon'])
            ->whereHas('DataPemohon', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('smart-governance.pengaduan.log', compact('PengaduanDesa'));
    }

    public function showDetail($id)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = Auth::id();

        // Ambil data pengaduan dengan validasi kepemilikan
        $pengaduan = LogPedas::with(['pengaduanDesa', 'dataPemohon'])
            ->whereHas('dataPemohon', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->findOrFail($id);

        return view('smart-governance.pengaduan.detail', compact('pengaduan'));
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

    public function destroy($id)
    {
        // Pastikan user sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = Auth::id();

        // Ambil data log yang dimiliki oleh user
        $log = LogPedas::with(['pengaduanDesa', 'dataPemohon'])
            ->whereHas('dataPemohon', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->findOrFail($id);

        // Hapus dokumen terkait jika ada
        if ($log->pengaduanDesa) {
            if ($log->pengaduanDesa->dokumen_pengaduan) {
                Storage::disk('public')->delete($log->pengaduanDesa->dokumen_pengaduan);
            }
            if ($log->pengaduanDesa->foto_pengaduan) {
                Storage::disk('public')->delete($log->pengaduanDesa->foto_pengaduan);
            }

            // Hapus pengaduan desa
            $log->pengaduanDesa->delete();
        }

        // Hapus data pemohon jika tidak digunakan di pengaduan lain
        if ($log->dataPemohon) {
            $pengaduanLain = PengaduanDesa::where('data_pemohon_id', $log->data_pemohon_id)->count();
            if ($pengaduanLain <= 1) {
                // Hapus file KTP, tanda tangan, dan selfie
                Storage::disk('public')->delete([
                    $log->dataPemohon->ktp_pemohon,
                    $log->dataPemohon->tanda_tangan_digital,
                    $log->dataPemohon->foto_selfie,
                ]);
                $log->dataPemohon->delete();
            }
        }

        // Hapus log
        $log->delete();

        return redirect()->route('pengaduandesa.log')->with('success', 'Pengaduan berhasil dihapus');
    }

    public function downloadFotoRespon($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = Auth::id();

        $pengaduan = LogPedas::with(['pengaduanDesa', 'dataPemohon'])
            ->whereHas('dataPemohon', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->findOrFail($id);

        if (!$pengaduan->foto_respon) {
            return back()->with('error', 'Foto respon tidak ditemukan');
        }

        // Path untuk file yang disimpan di public/uploads/respon-pedas
        $filePath = public_path('uploads/respon-pedas/' . $pengaduan->foto_respon);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File foto respon tidak ditemukan');
        }

        return response()->download($filePath);
    }

    public function downloadDokumenRespon($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = Auth::id();

        $pengaduan = LogPedas::with(['pengaduanDesa', 'dataPemohon'])
            ->whereHas('dataPemohon', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->findOrFail($id);

        if (!$pengaduan->dokumen_respon) {
            return back()->with('error', 'Dokumen respon tidak ditemukan');
        }

        // Path untuk file yang disimpan di public/uploads/respon-pedas
        $filePath = public_path('uploads/respon-pedas/' . $pengaduan->dokumen_respon);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File dokumen respon tidak ditemukan');
        }

        return response()->download($filePath);
    }

    public function downloadFotoPengaduan($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        $userId = Auth::id();

        $pengaduan = LogPedas::with(['pengaduanDesa', 'dataPemohon'])
            ->whereHas('dataPemohon', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->findOrFail($id);

        if (!$pengaduan->pengaduanDesa->foto_pengaduan) {
            return back()->with('error', 'Foto pengaduan tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $pengaduan->pengaduanDesa->foto_pengaduan);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File foto pengaduan tidak ditemukan');
        }

        return response()->download($filePath);
    }
}
