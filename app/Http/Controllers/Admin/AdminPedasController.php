<?php

namespace App\Http\Controllers\Admin;

use App\Models\LogPedas;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminPedasController extends Controller
{
    // Menampilkan semua antrian PEDAS dengan filter dan statistik
    public function index(Request $request)
    {
        // Query dasar
        $query = LogPedas::with(['pengaduanDesa', 'dataPemohon', 'dataPemohon.user']);

        // Filter berdasarkan user
        if ($request->filled('user_id')) {
            $query->whereHas('dataPemohon', function ($q) use ($request) {
                $q->where('user_id', $request->user_id);
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter berdasarkan pencarian nama
        if ($request->filled('search')) {
            $query->where('nama_pemohon', 'like', '%' . $request->search . '%');
        }

        // Urutkan berdasarkan tanggal terbaru
        $query->orderBy('created_at', 'desc');

        $antrianPedas = $query->get();

        // Ambil semua user untuk dropdown filter
        $users = User::orderBy('name')->get();

        return view('smart-governance.admin.pedas', compact('antrianPedas', 'users'));
    }

    // MENAMBAHKAN METHOD PREVIEW BARU
    public function preview($id)
    {
        $pengaduan = LogPedas::with(['pengaduanDesa', 'dataPemohon', 'dataPemohon.user'])->findOrFail($id);
        return view('smart-governance.admin.pedas-preview', compact('pengaduan'));
    }

    // Menampilkan detail pengaduan
    public function show($id)
    {
        $pengaduan = LogPedas::with(['pengaduanDesa', 'dataPemohon', 'dataPemohon.user'])->findOrFail($id);
        return view('smart-governance.admin.pedas-detail', compact('pengaduan'));
    }

    // Memperbarui status pengaduan
    public function updateStatus(Request $request, $id)
    {
        $logPedas = LogPedas::findOrFail($id);
        $logPedas->status = $request->status;
        $logPedas->save();

        return redirect()->back()->with('success', 'Status pengaduan berhasil diperbarui');
    }

    // Menghapus data pengaduan
    public function delete($id)
    {
        try {
            $logPedas = LogPedas::findOrFail($id);

            // Hapus file terkait jika ada
            if ($logPedas->foto_respon) {
                $fotoPath = public_path('uploads/respon-pedas/' . $logPedas->foto_respon);
                if (file_exists($fotoPath)) {
                    unlink($fotoPath);
                }
            }

            if ($logPedas->dokumen_respon) {
                $dokumenPath = public_path('uploads/respon-pedas/' . $logPedas->dokumen_respon);
                if (file_exists($dokumenPath)) {
                    unlink($dokumenPath);
                }
            }

            $logPedas->delete();

            return redirect()->back()->with('success', 'Data pengaduan berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus data pengaduan');
        }
    }

    // Memberikan respon terhadap pengaduan
    public function responPengaduan(Request $request, $id)
    {
        $request->validate([
            'respon'            => 'required|string',
            'foto_respon'       => 'nullable|file|mimes:jpeg,jpg,png|max:5120',
            'dokumen_respon'    => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $logPedas = LogPedas::findOrFail($id);
        $logPedas->respon = $request->respon;
        $logPedas->status = 'Selesai';

        // Jika ada upload foto respon
        if ($request->hasFile('foto_respon')) {
            $file = $request->file('foto_respon');
            $filename = time() . '_foto_respon_' . $logPedas->id . '_' . $file->getClientOriginalName();

            // Pastikan direktori ada
            $directory = public_path('uploads/respon-pedas');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Pindahkan file
            $file->move($directory, $filename);
            $logPedas->foto_respon = $filename;
        }

        // Jika ada upload dokumen respon
        if ($request->hasFile('dokumen_respon')) {
            $file = $request->file('dokumen_respon');
            $filename = time() . '_dokumen_respon_' . $logPedas->id . '_' . $file->getClientOriginalName();

            // Pastikan direktori ada
            $directory = public_path('uploads/respon-pedas');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            // Pindahkan file
            $file->move($directory, $filename);
            $logPedas->dokumen_respon = $filename;
        }

        $logPedas->save();

        return redirect()->route('admin.pedas.index')->with('success', 'Respon pengaduan berhasil dikirim');
    }

    public function downloadDokumenPengaduan($id)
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

        if (!$pengaduan->pengaduanDesa->dokumen_pengaduan) {
            return back()->with('error', 'Dokumen pengaduan tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $pengaduan->pengaduanDesa->dokumen_pengaduan);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File dokumen pengaduan tidak ditemukan');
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

    public function downloadKtpPemohon($id)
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

        if (!$pengaduan->dataPemohon->ktp_pemohon) {
            return back()->with('error', 'KTP pemohon tidak ditemukan');
        }

        $filePath = storage_path('app/public/' . $pengaduan->dataPemohon->ktp_pemohon);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File KTP pemohon tidak ditemukan');
        }

        return response()->download($filePath);
    }
}
