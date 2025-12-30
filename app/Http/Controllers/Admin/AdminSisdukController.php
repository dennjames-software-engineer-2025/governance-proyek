<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\LogSisduk;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminSisdukController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // Jika sudah ada middleware role, gunakan ini:
        // $this->middleware('role:admin');
    }

    public function index(Request $request)
    {
        $query = LogSisduk::with(['DataPemohon', 'user']);

        // Filter berdasarkan user jika ada
        if ($request->has('user_id') && $request->user_id) {
            $query->where('user_id', $request->user_id);
        }

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan nama pemohon
        if ($request->has('search') && $request->search) {
            $query->where('nama_pemohon', 'like', '%' . $request->search . '%');
        }

        // Filter berdasarkan tanggal
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logSisduk = $query->orderBy('created_at', 'desc')->get();

        // Ambil semua user untuk dropdown filter (kecuali admin)
        $users = User::where('role', '!=', 'admin')->get();

        return view('smart-governance.admin.sisduk', compact('logSisduk', 'users'));
    }

    public function detail($id)
    {
        $log = LogSisduk::with(['DataPemohon', 'user'])->findOrFail($id);

        // Validasi akses admin (opsional, jika ingin membatasi admin tertentu)
        // if (Auth::user()->role !== 'admin') {
        //     abort(403, 'Unauthorized action.');
        // }

        // Ambil dokumen terkait
        $document = null;
        if ($log->documentable_type && $log->documentable_id) {
            $document = $log->documentable;
        }

        $ambilFile = $log->DataPemohon->nik_pemohon ?? null;

        return view('smart-governance.admin.sisduk-detail', compact('log', 'document', 'ambilFile'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Proses,Selesai,Ditolak',
            'respon' => 'required|string|max:1000',
            'dokumen' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120', // Max 5MB
        ]);

        $log = LogSisduk::findOrFail($id);

        $log->status = $request->status;
        $log->respon = $request->respon;

        // Menangani upload dokumen jika ada
        if ($request->hasFile('dokumen')) {
            try {
                $file = $request->file('dokumen');
                $fileName = 'sisduk_' . $log->id . '_' . time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('public/sisduk/dokumen', $fileName);

                // Jika sudah ada dokumen sebelumnya, hapus
                if ($log->aksi && Storage::exists('public/sisduk/dokumen/' . $log->aksi)) {
                    Storage::delete('public/sisduk/dokumen/' . $log->aksi);
                }

                $log->aksi = $fileName;
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Gagal mengupload dokumen: ' . $e->getMessage());
            }
        }

        // Tambahkan log aktivitas admin
        $log->respon .= "\n\n[Diproses oleh Admin: " . Auth::user()->name . " pada " . now()->format('d-m-Y H:i:s') . "]";

        $log->save();

        return redirect()->route('admin.sisduk.detail', $id)->with('success', 'Status dan respons berhasil diperbarui');
    }

    // Method tambahan untuk preview dokumen
    public function preview($id)
    {
        $log = LogSisduk::with(['DataPemohon', 'user'])->findOrFail($id);

        // Pastikan ada tipe dan ID dokumen
        if (!$log->documentable_type || !$log->documentable_id) {
            return redirect()->back()->with('error', 'Informasi dokumen tidak lengkap.');
        }

        // Mapping tipe dokumen ke view yang sesuai
        $viewMap = [
            'App\Models\AktaKelahiran'              => 'smart-governance.sisduk.AktaKelahiran.preview',
            'App\Models\AktaKematian'               => 'smart-governance.sisduk.AktaKematian.preview',
            'App\Models\AktaPerceraian'             => 'smart-governance.sisduk.AktaPerceraian.preview',
            'App\Models\AktaPerkawinan'             => 'smart-governance.sisduk.AktaPerkawinan.preview',
            'App\Models\Legalisir'                  => 'smart-governance.sisduk.Legalisir.preview',
            'App\Models\Keabsahan'                  => 'smart-governance.sisduk.Keabsahan.preview',
            'App\Models\PerubahanAktaKelahiran'     => 'smart-governance.sisduk.PerubahanAktaKelahiran.preview',
            'App\Models\PerubahanAktaKematian'      => 'smart-governance.sisduk.PerubahanAktaKematian.preview',
            'App\Models\PerubahanAktaPerceraian'    => 'smart-governance.sisduk.PerubahanAktaPerceraian.preview',
            'App\Models\PerubahanAktaPerkawinan'    => 'smart-governance.sisduk.PerubahanAktaPerkawinan.preview',
            'App\Models\CetakUlangDokumen'          => 'smart-governance.sisduk.CetakUlangDokumen.preview',
            'App\Models\DataPengangkatanAnak'       => 'smart-governance.sisduk.DataPengangkatanAnak.preview',
            'App\Models\GelarAkademis'              => 'smart-governance.sisduk.GelarAkademis.preview',
            'App\Models\GelarBangsawan'             => 'smart-governance.sisduk.GelarBangsawan.preview',
            'App\Models\GelarKeagamaan'             => 'smart-governance.sisduk.GelarKeagamaan.preview',
            'App\Models\PecahKartuKeluarga'         => 'smart-governance.sisduk.PecahKartuKeluarga.preview',
            'App\Models\PengajuanKtpElektronik'     => 'smart-governance.sisduk.PengajuanKtpElektronik.preview',
        ];

        // Ambil view name berdasarkan tipe dokumen
        $viewName = $viewMap[$log->documentable_type] ?? null;

        if (!$viewName) {
            return redirect()->back()->with('error', 'Tipe dokumen tidak dikenali.');
        }

        // Cek apakah model class tersedia
        $modelType = $log->documentable_type;
        if (!class_exists($modelType)) {
            return redirect()->back()->with('error', 'Model dokumen tidak ditemukan.');
        }

        // Ambil data dokumen (admin bisa akses semua)
        $document = $modelType::findOrFail($log->documentable_id);

        // Tampilkan view dengan flag admin
        return view($viewName, compact('document', 'log'))->with('isAdmin', true);
    }

    // Method untuk hapus dokumen (jika diperlukan)
    public function destroy($id)
    {
        $log = LogSisduk::findOrFail($id);

        // Hapus file dokumen jika ada
        if ($log->aksi && Storage::exists('public/sisduk/dokumen/' . $log->aksi)) {
            Storage::delete('public/sisduk/dokumen/' . $log->aksi);
        }

        $log->delete();

        return redirect()->route('admin.sisduk.index')->with('success', 'Data berhasil dihapus.');
    }

    // Method untuk statistik (bonus)
    public function statistics()
    {
        $stats = [
            'total' => LogSisduk::count(),
            'proses' => LogSisduk::where('status', 'Proses')->count(),
            'selesai' => LogSisduk::where('status', 'Selesai')->count(),
            'ditolak' => LogSisduk::where('status', 'Ditolak')->count(),
            'today' => LogSisduk::whereDate('created_at', today())->count(),
            'this_month' => LogSisduk::whereMonth('created_at', now()->month)->count(),
        ];

        return response()->json($stats);
    }
}
