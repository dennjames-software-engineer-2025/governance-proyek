<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\UserMiddleware;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LogPedasController;
use App\Http\Controllers\KeabsahanController;
use App\Http\Controllers\LegalisirController;
use App\Http\Controllers\LogSisdukController;
use App\Http\Controllers\Admin\SuperController;
use App\Http\Controllers\AktaKematianController;
use App\Http\Controllers\AktaKelahiranController;
use App\Http\Controllers\GelarAkademisController;
use App\Http\Controllers\PengaduanDesaController;
use App\Http\Controllers\AktaPerceraianController;
use App\Http\Controllers\AktaPerkawinanController;
use App\Http\Controllers\GelarBangsawanController;
use App\Http\Controllers\GelarKeagamaanController;
use App\Http\Controllers\Admin\AdminPedasController;
use App\Http\Controllers\Admin\AdminSisdukController;
use App\Http\Controllers\CetakUlangDokumenController;
use App\Http\Controllers\PecahKartuKeluargaController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\DataPengangkatanAnakController;
use App\Http\Controllers\PerubahanAktaKematianController;
use App\Http\Controllers\PengajuanKtpElektronikController;
use App\Http\Controllers\PerubahanAktaKelahiranController;
use App\Http\Controllers\PerubahanAktaPerceraianController;
use App\Http\Controllers\PerubahanAktaPerkawinanController;
use App\Models\DataPengangkatanAnak;

// Method Log Out
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');


// Method Admin

Route::prefix('admin')->name('admin.')->middleware(['auth', AdminMiddleware::class])->group(function () {
    // Rute admin Anda di sini
});

// End Method Admin

// Method Edit Profil
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete.photo');
    Route::get('/sisduk/download/{id}', [LogSisdukController::class, 'downloadDocument'])->name('sisduk.download');
});
// End Method Edit Profil

// Method User

Route::prefix('user')->name('user.')->middleware(['auth', UserMiddleware::class])->group(function () {
    // Rute user Anda di sini
});

// End Method User

// Route General
Route::get('/', function () {
    if (auth()->check()) {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return redirect()->route('halaman.index');
        } elseif ($role === 'user') {
            return redirect()->route('homepage');
        }
    }

    return redirect()->away('https://desamerahputih.org/login');
});
// END Route General

//Route::get('/', function () {
//    return view('welcome');
//});


// Method Authentication
Auth::routes();

Route::get('password/reset', [ForgotPasswordController::class, 'showResetForm'])->name('password.request');
Route::post('password/reset', [ForgotPasswordController::class, 'resetPassword'])->name('password.reset.update');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
// End Method Authentication



// Rute Admin

Route::middleware(['auth', 'role:admin'])->prefix('admin/dashboard')->group(function () {

    // Halaman utama antrian SISDUK (menampilkan semua pengajuan)
    Route::get('antriansisduk', [AdminSisdukController::class, 'index'])->name('admin.sisduk.index');

    // Detail pengajuan SISDUK tertentu
    Route::get('antriansisduk/detail/{id}', [AdminSisdukController::class, 'detail'])->name('admin.sisduk.detail');

    // Update status pengajuan (Proses/Selesai/Ditolak)
    Route::post('antriansisduk/update-status/{id}', [AdminSisdukController::class, 'updateStatus'])->name('admin.sisduk.update-status');

    // Preview dokumen pengajuan (admin bisa lihat semua)
    Route::get('antriansisduk/preview/{id}', [AdminSisdukController::class, 'preview'])->name('admin.sisduk.preview');

    // Hapus pengajuan (jika diperlukan)
    Route::delete('antriansisduk/delete/{id}', [AdminSisdukController::class, 'destroy'])->name('admin.sisduk.delete');

    // API untuk statistik (untuk dashboard)
    Route::get('antriansisduk/statistics', [AdminSisdukController::class, 'statistics'])->name('admin.sisduk.statistics');

    // Route Konten Antrian PEDAS
    Route::get('antrianpedas', [AdminPedasController::class, 'index'])->name('admin.pedas.index');
    Route::post('antrianpedas/update-status/{id}', [AdminPedasController::class, 'updateStatus'])->name('admin.pedas.updateStatus');
    Route::post('antrianpedas/respon/{id}', [AdminPedasController::class, 'responPengaduan'])->name('admin.pedas.respon');
    Route::get('antrianpedas/{id}', [AdminPedasController::class, 'show'])->name('admin.pedas.show');
    Route::get('/antrianpedas/{id}/preview', [AdminPedasController::class, 'preview'])->name('admin.pedas.preview');


    // Rute yang kurang:
    Route::delete('antrianpedas/{id}', [AdminPedasController::class, 'delete'])->name('admin.pedas.delete');

    // Rute Download Files
    Route::get('antrianpedas/{id}/download-dokumen', [AdminPedasController::class, 'downloadDokumenPengaduan'])->name('admin.pedas.download.dokumen');
    Route::get('antrianpedas/{id}/download-foto', [AdminPedasController::class, 'downloadFotoPengaduan'])->name('admin.pedas.download.foto');
    Route::get('antrianpedas/{id}/download-ktp', [AdminPedasController::class, 'downloadKtpPemohon'])->name('admin.pedas.download.ktp');

    // Route Konten Dashboard Admin
    // Route::get('supersisduk', [DashboardAdminController::class, 'halamanSuperSisduk'])->name('super.index');
    Route::get('supersisduk', [SuperController::class, 'index'])->name('admin.super');
    Route::post('supersisduk/generate-pdf', [SuperController::class, 'generatePDF'])->name('admin.super.generate-pdf');

    // Route konten Dashboard Admin
    Route::get('/', [DashboardAdminController::class, 'halamanDashboard'])->name('halaman.index');
});


// Rute User

Route::middleware(['auth', 'role:user'])->prefix('user/smartgovernance')->group(function () {

    //Homepage Smart Governance
    Route::get('/homepagegovernance', function () {
        return view('smart-governance.homepage');
    })->name('homepage');
    // End Homepage

    // Beranda SISDUK
    Route::get('/berandasisduk', function () {
        return view('smart-governance.sisduk.beranda');
    })->name('berandasisduk');
    // End Beranda SISDUK


    // Method Log SISDUK
    // Halaman utama log SISDUK (daftar pengajuan user)
    Route::get('/log-sisduk', [LogSisdukController::class, 'show'])->name('log.sisduk.index');

    // Preview dokumen pengajuan
    Route::get('/log-sisduk/{id}/preview', [LogSisdukController::class, 'preview'])->name('log.sisduk.preview');

    // Hapus pengajuan (hanya jika belum diproses)
    Route::delete('/log-sisduk/{id}', [LogSisdukController::class, 'destroy'])->name('log.sisduk.destroy');

    // Detail status pengajuan
    Route::get('/log-sisduk/{id}/detail', [LogSisdukController::class, 'detail'])->name('log.sisduk.detail');

    // Melihat respon lengkap dari admin
    Route::get('/log-sisduk/{id}/respon', [LogSisdukController::class, 'viewRespon'])->name('log.sisduk.respon');

    // Download file respon admin
    Route::get('/log-sisduk/files/{fileId}/download', [LogSisdukController::class, 'downloadFile'])->name('log.sisduk.file.download');

    // Download dokumen hasil (dokumen yang diproses)
    Route::get('/log-sisduk/{id}/download', [LogSisdukController::class, 'downloadDocument'])->name('log.sisduk.document.download');
    // End Method Log SISDUK

    // // Log Pengaduan Desa
    // // Beralih ke Halaman LOG PeDas
    // Route::get('/halamanlogpedas', [LogPedasController::class, 'show'])->name('halamanlogpedas');

    // // Menghapus Data LOG PeDas
    // Route::delete('/log-pedas/{id}', [LogPedasController::class, 'destroy'])->name('hapuslogpedas');

    // // Preview LOG PeDas
    // Route::get('/log-pedas/preview/{id}', [LogPedasController::class, 'preview'])->name('previewlogpedas');

    // // Download Foto di Log PeDas
    // Route::get('/log-pedas/download-foto/{id}', [LogPedasController::class, 'downloadFoto'])->name('pengaduan.download.foto');

    // // Download Dokumen di Log PeDas
    // Route::get('/log-pedas/download-dokumen/{id}', [LogPedasController::class, 'downloadDokumen'])->name('pengaduan.download.dokumen');

    // // End Log Pengaduan Desa

    // DOKUMEN AKTA KEMATIAN

    // Method Redirect halaman Syarat Akta Kematian
    Route::get('/syarataktakematian', [AktaKematianController::class, 'syarat'])->name('aktakematian.syarat');

    // Method Redirect halaman Form Akta Kematian
    Route::get('/formaktakematian', [AktaKematianController::class, 'form'])->name('aktakematian.form');

    // Mengeksekusi method Store Akta Kematian Controller
    Route::post('/HasilAktaKematian', [AktaKematianController::class, 'store'])->name('aktakematian.store');

    // Preview Dokumen Akta Kematian
    Route::get('/previewaktakematian', [AktaKematianController::class, 'preview'])->name('previewaktakematian');

    //END DOKUMEN AKTA KEMATIAN



    // DOKUMEN AKTA KELAHIRAN

    // Method Redirect halaman Syarat Akta Kelahiran
    Route::get('/syarataktakelahiran', [AktaKelahiranController::class, 'syarat'])->name('aktakelahiran.syarat');

    // Method Redirect halaman Form Akta Kelahiran
    Route::get('/formaktakelahiran', [AktaKelahiranController::class, 'form'])->name('aktakelahiran.form');

    // Mengeksekusi method Store Akta Kelahiran Controller
    Route::post('/HasilAktaKelahiran', [AktaKelahiranController::class, 'store'])->name('aktakelahiran.store');

    // Preview Dokumen Akta Kelahiran
    Route::get('/previewaktakelahiran', [AktaKelahiranController::class, 'preview'])->name('previewaktakelahiran');

    // END DOKUMEN AKTA KELAHIRAN



    //DOKUMEN AKTA PERCERAIAN

    // Menampilkan Form Akta Perceraian
    Route::get('/formaktaperceraian', [AktaPerceraianController::class, 'form'])->name('aktaperceraian.form');

    // Menampilkan Syarat Akta Perceraian
    Route::get('/syarataktaperceraian', [AktaPerceraianController::class, 'syarat'])->name('aktaperceraian.syarat');

    // Mengeksekusi Method Store Akta Perceraian Controller
    Route::post('/hasilaktaperceraian', [AktaPerceraianController::class, 'store'])->name('aktaperceraian.store');

    //END OF DOKUMEN AKTA PERCERAIAN



    //DOKUMEN AKTA PERKAWINAN

    // Menampilkan Form Akta Perkawinan
    Route::get('/formaktaperkawinan', [AktaPerkawinanController::class, 'form'])->name('aktaperkawinan.form');

    // Eksekusi Method Store Akta Perkawinan Controller
    Route::post('/submitaktaperkawinan', [AktaPerkawinanController::class, 'store'])->name('aktaperkawinan.store');

    // Menampilkan Syarat Akta Perkawinan
    Route::get('/syarataktaperkawinan', [AktaPerkawinanController::class, 'syarat'])->name('aktaperkawinan.syarat');

    //END OF DOKUMEN AKTA PERKAWINAN


    // KEABSAHAN

    // Menampilkan Syarat Keabsahan
    Route::get('/syaratkeabsahan', [KeabsahanController::class, 'syarat'])->name('keabsahan.syarat');

    // Menampilkan Form Keabsahan
    Route::get('/formkeabsahan', [KeabsahanController::class, 'form'])->name('keabsahan.form');

    // Eksekusi Method Store Keabsahan
    Route::post('/storekeabsahan', [KeabsahanController::class, 'store'])->name('keabsahan.store');

    // END OF KEABSAHAN



    // LEGALISIR

    // Menampilkan Syarat Legalisir
    Route::get('/syaratlegalisir', [LegalisirController::class, 'syarat'])->name('legalisir.syarat');

    // Menampilkan Form Legalisir
    Route::get('/formlegalisir', [LegalisirController::class, 'form'])->name('legalisir.form');

    // Mengeksekusi Method Store Legalisir
    Route::post('/storelegalisir', [LegalisirController::class, 'store'])->name('legalisir.store');
    // END OF LEGALISIR



    // PERUBAHAN AKTA KELAHIRAN

    // Menampilkan Syarat Perubahan Akta Kelahiran
    Route::get('/syaratperubahankelahiran', [PerubahanAktaKelahiranController::class, 'syarat'])->name('perubahankelahiran.syarat');

    // Menampilkan Form Perubahan Akta Kelahiran
    Route::get('/formperubahankelahiran', [PerubahanAktaKelahiranController::class, 'form'])->name('perubahankelahiran.form');

    // Mengeksekusi Method Store Perubahan Akta Kelahiran
    Route::post('/storeperubahankelahiran', [PerubahanAktaKelahiranController::class, 'store'])->name('perubahankelahiran.store');

    // END OF PERUBAHAN AKTA KELAHIRAN



    // PERUBAHAN AKTA KEMATIAN

    // Menampilkan Syarat Perubahan Akta Kematian
    Route::get('/syaratperubahankematian', [PerubahanAktaKematianController::class, 'syarat'])->name('perubahankematian.syarat');

    // Menampilkan Form Perubahan Akta Kematian
    Route::get('/formperubahankematian', [PerubahanAktaKematianController::class, 'form'])->name('perubahankematian.form');

    // Mengeksekusi Method Store Perubahan Akta Kematian
    Route::post('/storeperubahankematian', [PerubahanAktaKematianController::class, 'store'])->name('perubahankematian.store');

    // END OF PERUBAHAN AKTA KEMATIAN



    // PERUBAHAN AKTA PERCERAIAN

    // Menampilkan Syarat Perubahan Akta Perceraian
    Route::get('/syaratperubahancerai', [PerubahanAktaPerceraianController::class, 'syarat'])->name('perubahancerai.syarat');

    // Menampilkan Form Perubahan Akta Perceraian
    Route::get('/formperubahancerai', [PerubahanAktaPerceraianController::class, 'form'])->name('perubahancerai.form');

    // Mengeksekusi Method Store Perubahan Akta Perceraian
    Route::post('/storeperubahancerai', [PerubahanAktaPerceraianController::class, 'store'])->name('perubahancerai.store');

    // END OF PERUBAHAN AKTA PERCERAIAN



    // CETAK ULANG DOKUMEN KEPENDUDUKAN

    // Method Store CUDK
    Route::post('/storecetakulang', [CetakUlangDokumenController::class, 'store'])->name('cudk.store');

    // Form CUDK
    Route::get('/formcetakulang', [CetakUlangDokumenController::class, 'form'])->name('cudk.form');

    // Syarat CUDK
    Route::get('/syaratcetakulang', [CetakUlangDokumenController::class, 'syarat'])->name('cudk.syarat');

    // Preview Dokumen Akta Kelahiran
    Route::get('/previewdokumencetakulang', [AktaKelahiranController::class, 'preview'])->name('cudk.preview');

    // END CETAK ULANG DOKUMEN KEPENDUDUKAN



    // PECAH KARTU KELUARGA

    // Method Store Pecah KK
    Route::post('/storepecahkk', [PecahKartuKeluargaController::class, 'store'])->name('pecahkk.store');

    // Form Pecah KK
    Route::get('/formpecahkk', [PecahKartuKeluargaController::class, 'form'])->name('pecahkk.form');

    // Syarat Pecah KK
    Route::get('/syaratpecahkk', [PecahKartuKeluargaController::class, 'syarat'])->name('pecahkk.syarat');

    // END PECAH KARTU KELUARGA



    // PENGAJUAN KTP ELEKTRONIK

    // Method Store Pecah KK
    Route::post('/storepengajuanktp', [PengajuanKtpElektronikController::class, 'store'])->name('pengajuanktp.store');

    // Form Pecah KK
    Route::get('/formpengajuanktp', [PengajuanKtpElektronikController::class, 'form'])->name('pengajuanktp.form');

    // Syarat Pecah KK
    Route::get('/syaratpengajuanktp', [PengajuanKtpElektronikController::class, 'syarat'])->name('pengajuanktp.syarat');

    // END PENGAJUAN KTP ELEKTRONIK



    // PENGAJUAN GELAR AKADEMIS

    // Method Store Pecah KK
    Route::post('/storepengajuangelarakademis', [GelarAkademisController::class, 'store'])->name('gelarakademis.store');

    // Form Pecah KK
    Route::get('/formpengajuangelarakademis', [GelarAkademisController::class, 'form'])->name('gelarakademis.form');

    // Syarat Pecah KK
    Route::get('/syaratpengajuangelarakademis', [GelarAkademisController::class, 'syarat'])->name('gelarakademis.syarat');

    // END PENGAJUAN GELAR AKADEMIS



    // PENGAJUAN GELAR BANGSAWAN

    // Method Store Pecah KK
    Route::post('/storepengajuangelarbangsawan', [GelarBangsawanController::class, 'store'])->name('gelarbangsawan.store');

    // Form Pecah KK
    Route::get('/formpengajuangelarbangsawan', [GelarBangsawanController::class, 'form'])->name('gelarbangsawan.form');

    // Syarat Pecah KK
    Route::get('/syaratpengajuangelarbangsawan', [GelarBangsawanController::class, 'syarat'])->name('gelarbangsawan.syarat');

    // END PENGAJUAN GELAR BANGSAWAN



    // PENGAJUAN GELAR KEAGAMAAN

    // Method Store Pecah KK
    Route::post('/storepengajuangelarkeagamaan', [GelarKeagamaanController::class, 'store'])->name('gelarkeagamaan.store');

    // Form Pecah KK
    Route::get('/formpengajuangelarkeagamaan', [GelarKeagamaanController::class, 'form'])->name('gelarkeagamaan.form');

    // Syarat Pecah KK
    Route::get('/syaratpengajuangelarkeagamaan', [GelarKeagamaanController::class, 'syarat'])->name('gelarkeagamaan.syarat');

    // END PENGAJUAN GELAR KEAGAMAAN



    // PERUBAHAN AKTA PERKAWINAN

    // Menampilkan Syarat Perubahan Akta Perkawinan
    Route::get('/syaratperubahankawin', [PerubahanAktaPerkawinanController::class, 'syarat'])->name('perubahankawin.syarat');

    // Menampilkan Form Perubahan Akta Perkawinan
    Route::get('/formperubahankawin', [PerubahanAktaPerkawinanController::class, 'form'])->name('perubahankawin.form');

    // Mengeksekusi Method Store Perubahan Akta Perkawinan
    Route::post('/storeperubahankawin', [PerubahanAktaPerkawinanController::class, 'store'])->name('perubahankawin.store');

    // End Perubahan Akta Perkawinan


    // DATA PENGANGKATAN ANAK

    // Menampilkan Syarat Pengangkatan Anak
    Route::get('/syaratpengangkatananak', [DataPengangkatanAnakController::class, 'syarat'])->name('pengangkatananak.syarat');

    // Menampilkan Form Pengangkatan Anak
    Route::get('/formpengangkatananak', [DataPengangkatanAnakController::class, 'form'])->name('pengangkatananak.form');

    // Menampilkan Store Pengangkatan Anak
    Route::post('/validasipengangkatananak', [DataPengangkatanAnakController::class, 'store'])->name('pengangkatananak.store');

    // Menampilkan Review Dokumen Pengangkatan Anak
    Route::get('/reviewdokumenpengangkatananak', [DataPengangkatanAnakController::class, 'preview'])->name('pengangkatananak.review');

    // END DATA PENGANGKATAN ANAK


    // Menampilkan Syarat Pengaduan Desa
    Route::get('/syarat-pengaduan-desa', [PengaduanDesaController::class, 'syarat'])
        ->name('pengaduandesa.syarat');

    // Menampilkan Form Pengaduan Desa
    Route::get('/form-pengaduan-desa', [PengaduanDesaController::class, 'form'])
        ->name('pengaduandesa.form');

    // Mengeksekusi Method Store Pengaduan Desa
    Route::post('/store-pengaduan-desa', [PengaduanDesaController::class, 'store'])
        ->name('pengaduandesa.store');

    // Menampilkan log pengaduan user
    Route::get('/log-pengaduan-desa', [PengaduanDesaController::class, 'log'])
        ->name('pengaduandesa.log');

    // Menampilkan detail lengkap dari salah satu pengaduan user
    Route::get('/pengaduan-desa/{id}/detail', [PengaduanDesaController::class, 'showDetail'])
        ->name('pengaduandesa.detail');

    Route::delete('/pengaduan-desa/{id}/hapus', [PengaduanDesaController::class, 'destroy'])
        ->name('pengaduandesa.destroy');

    // // Preview LOG PeDas
    Route::get('/log-pedas/preview/{id}', [LogPedasController::class, 'preview'])->name('previewlogpedas');

    // Routes untuk download file respon admin
    Route::get('/pengaduan-desa/download/foto/{id}', [PengaduanDesaController::class, 'downloadFotoRespon'])->name('pengaduan.download.foto');
    Route::get('/pengaduan-desa/download/dokumen/{id}', [PengaduanDesaController::class, 'downloadDokumenRespon'])->name('pengaduan.download.dokumen');

    // Routes untuk download file pengaduan user
    Route::get('/pengaduan-desa/download/dokumen-pengaduan/{id}', [PengaduanDesaController::class, 'downloadDokumenPengaduan'])->name('pengaduan.download.dokumen.pengaduan');
    Route::get('/pengaduan-desa/download/foto-pengaduan/{id}', [PengaduanDesaController::class, 'downloadFotoPengaduan'])->name('pengaduan.download.foto.pengaduan');
    Route::get('/pengaduan-desa/download/ktp/{id}', [PengaduanDesaController::class, 'downloadKtpPemohon'])->name('pengaduan.download.ktp');
});
// End Rute User
