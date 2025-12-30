<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class SuperController extends Controller
{
    public function index()
    {
        return view('smart-governance.admin.super');
    }

    public function generatePDF(Request $request)
    {
        // Validasi input
        $request->validate([
            'namaPemohon'           => 'required|string|max:255',
            'tipeDokumen'           => 'required|string',
            'jenisKelamin'          => 'required|in:Laki-laki,Perempuan',
            'nomorKK'               => 'required|string|max:16',
            'nomorTelepon'          => 'required|string',
            'kewarganegaraan'       => 'required|string|max:100',
            'asalDesa'              => 'required|string|max:100',
            'provinsi'              => 'required|string|max:100',
            'kabupaten'             => 'required|string|max:100',
            'kecamatan'             => 'required|string|max:100',
            'alamat'                => 'required|string',
            'alasan'                => 'required|string',
            'nik'                   => 'required|string|max:16',
            'tanggalSurat'          => 'required|date',
            'namaAdmin'             => 'required|string|max:255',
            'tanda_tangan_digital'  => 'required|string', // Base64 signature
        ]);

        // Format tanggal ke bahasa Indonesia
        $tanggalSurat = Carbon::parse($request->tanggalSurat);
        Carbon::setLocale('id');
        $tanggalFormatted = $tanggalSurat->isoFormat('D MMMM Y');

        // Process signature
        $signatureData = null;
        if ($request->tanda_tangan_digital) {
            // Decode base64 signature
            $signature = $request->tanda_tangan_digital;

            // Remove the data:image/png;base64, part
            if (strpos($signature, 'data:image/png;base64,') === 0) {
                $signature = substr($signature, strlen('data:image/png;base64,'));
            }

            // Generate unique filename for signature
            $signatureFilename = 'signature_' . time() . '_' . uniqid() . '.png';

            // Save signature temporarily (you can also embed it directly in PDF)
            $signaturePath = storage_path('app/temp/' . $signatureFilename);

            // Create temp directory if it doesn't exist
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0755, true);
            }

            // Save decoded image
            file_put_contents($signaturePath, base64_decode($signature));

            $signatureData = $signaturePath;
        }

        // Data untuk view
        $data = [
            'namaPemohon'       => $request->namaPemohon,
            'tipeDokumen'       => $request->tipeDokumen,
            'jenisKelamin'      => $request->jenisKelamin,
            'alamat'            => $request->alamat,
            'alasan'            => $request->alasan,
            'nik'               => $request->nik,
            'nomorKK'           => $request->nomorKK,
            'nomorTelepon'      => $request->nomorTelepon,
            'tanggalSurat'      => $request->tanggalSurat,
            'tanggalFormatted'  => $tanggalFormatted,
            'asalDesa'          => $request->asalDesa,
            'kewarganegaraan'   => $request->kewarganegaraan,
            'provinsi'          => $request->provinsi,
            'kabupaten'         => $request->kabupaten,
            'kecamatan'         => $request->kecamatan,
            'namaAdmin'         => $request->namaAdmin,
            'signatureData'     => $signatureData,
            'signatureBase64'   => $request->tanda_tangan_digital // For direct embedding
        ];

        try {
            // Generate PDF
            $pdf = PDF::loadView('smart-governance.admin.surat-pernyataan', $data);

            // Atur ukuran kertas dan orientasi
            $pdf->setPaper('A4', 'portrait');

            // Clean filename for download
            $cleanName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $request->namaPemohon);
            $filename = 'Surat_Pernyataan_' . $cleanName . '_' . date('Y-m-d') . '.pdf';

            // Clean up temporary signature file
            if ($signatureData && file_exists($signatureData)) {
                unlink($signatureData);
            }

            // Download PDF
            return $pdf->download($filename);
        } catch (\Exception $e) {
            // Clean up temporary signature file in case of error
            if ($signatureData && file_exists($signatureData)) {
                unlink($signatureData);
            }

            return back()->with('error', 'Terjadi kesalahan saat membuat PDF: ' . $e->getMessage());
        }
    }
}
