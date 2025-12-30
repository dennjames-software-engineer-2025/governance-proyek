<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Dokumen Pengangkatan Anak</title>
    
    {{-- Bootstrap CSS (v5.3) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    {{-- End Bootstrap CSS (v5.3) --}}

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    {{-- End Bootstrap Icons --}}
    
    {{-- Custom CSS --}}
    <style>

        /* Class Line 76 */
        .document-preview {
            background-color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        /* End Class Line 76 */

        /* Line 82 */
        .preview-header {
            border-bottom: 2px solid #1a8754;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }
        /* End Line 82 */

        /* Line 103, 192, 266, 293, 351 */
        .preview-section {
            margin-bottom: 1.5rem;
        }
        /* End Line 103, 192, 266, 293, 351 */

        /* Line 111 */
        .preview-label {
            font-weight: 600;
            color: #1a8754;
        }
        /* End Line  */

    </style>
    
    {{-- Google Font - Poppins --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    {{-- End Google Font - Poppins --}}

</head>

<body>

    <div class="container py-5">
        <div class="header-section fade-in">
            <div class="row align-items-center">

                {{-- Preview Dokumen Kependudukan --}}
                <div class="col-md-6">
                    <h1 class="page-title mb-0">Preview Dokumen Pengangkatan Anak</h1>
                    <p class="text-white-50 mb-md-0">Detail Permohonan Dokumen Pengangkatan Anak</p>
                </div>
                {{-- End Preview Dokumen Kependudukan --}}

                {{-- Button "Kembali ke Log" --}}
                <div class="col-md-6">
                    <div class="nav-buttons text-md-end mt-3 mt-md-0">
                        <a href="{{ route('log.sisduk.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Log
                        </a>
                    </div>
                </div>
                {{-- End Button "Kembali ke Log" --}}

            </div>
        </div>

        <div class="document-preview fade-in-delay-1">

            {{-- Informasi Permohonan --}}
            <div class="preview-header">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Informasi Permohonan</h4>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <span
                            class="badge bg-{{ $log->status == 'Proses' ? 'warning' : ($log->status == 'Selesai' ? 'success' : 'danger') }} p-2">
                            <i
                                class="bi {{ $log->status == 'Proses' ? 'bi-hourglass-split' : ($log->status == 'Selesai' ? 'bi-check-circle' : 'bi-x-circle') }} me-1"></i>
                            {{ $log->status }}
                        </span>
                    </div>
                </div>
            </div>
            {{-- End Informasi Permohonan --}}

            {{-- Informasi Pemohon --}}
            <div class="preview-section">
                <h5 class="mb-3">Data Pemohon</h5>
                <div class="row">
                    {{-- Nama Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Nama Pemohon:</span>
                            <p>{{ $document->dataPemohon->nama_lengkap_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End Nama Pemohon --}}

                    {{-- Jenis Kelamin Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Jenis Kelamin Pemohon:</span>
                            <p>{{ $document->dataPemohon->jenis_kelamin_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End Jenis Kelamin Pemohon --}}

                    {{-- No KK Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">No. Kartu Keluarga Pemohon:</span>
                            <p>{{ $document->dataPemohon->no_kk_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End No KK Pemohon --}}

                    {{-- NIK Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">NIK Pemohon:</span>
                            <p>{{ $document->dataPemohon->nik_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End NIK Pemohon --}}

                    {{-- No Telepon Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">No. Telepon Pemohon:</span>
                            <p>{{ $document->dataPemohon->no_telepon_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End No Telepon Pemohon --}}

                    {{-- Kewarganegaraan Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Kewarganegaraan :</span>
                            <p>{{ $document->dataPemohon->kewarganegaraan_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End Kewarganegaraan Pemohon --}}

                    {{-- Provinsi Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Provinsi:</span>
                            <p>{{ $document->dataPemohon->provinsi }}</p>
                        </div>
                    </div>
                    {{-- End Provinsi Pemohon --}}

                    {{-- Kabupaten / Kota --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Kabupaten:</span>
                            <p>{{ $document->dataPemohon->kabupaten }}</p>
                        </div>
                    </div>
                    {{-- End Kabupaten / Kota --}}

                    {{-- Kecamatan --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Kecamatan:</span>
                            <p>{{ $document->dataPemohon->kecamatan }}</p>
                        </div>
                    </div>
                    {{-- End Kecamatan --}}

                    {{-- Asal Desa Pemohon --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Asal Desa Pemohon:</span>
                            <p>{{ $document->dataPemohon->asal_desa_pemohon }}</p>
                        </div>
                    </div>
                    {{-- End Asal Desa Pemohon --}}

                    {{-- Tanggal Pengajuan --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Pengajuan:</span>
                            <p>{{ $log->created_at->format('d M Y H:i') }}</p>
                        </div>
                    </div>
                    {{-- End Tanggal Pengajuan --}}

                </div>
            </div>
            {{-- End Informasi Pemohon --}}

            {{-- Preview Dokumen Pengangkatan Anak --}}
            <div class="preview-section">
                <h5 class="mb-3">Dokumen Pengangkatan Anak</h5>
                <div class="row">
                    <div class="col-md-6">

                        {{-- Nama Lengkap Anak --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Lengkap Anak:</span>
                            <p>{{ $document->nama_lengkap_anak }}</p>
                        </div>
                        {{-- End Nama Lengkap Anak --}}

                        {{-- NIK Anak --}}
                        <div class="mb-3">
                            <span class="preview-label">NO NIK Anak:</span>
                            <p>{{ $document->nik_anak }}</p>
                        </div>
                        {{-- End NIK Anak --}}

                        {{-- Tempat Lahir Anak --}}
                        <div class="mb-3">
                            <span class="preview-label">Tempat Lahir:</span>
                            <p>{{ $document->tempat_lahir_anak }}</p>
                        </div>
                        {{-- End Tempat Lahir Anak --}}

                        {{-- Tanggal Lahir Anak --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Lahir:</span>
                            <p>{{ $document->tanggal_lahir_anak }}</p>
                        </div>
                        {{-- End Tanggal Lahir Anak --}}

                        {{-- Jenis Kelamin Anak --}}
                        <div class="mb-3">
                            <span class="preview-label">Jenis Kelamin:</span>
                            <p>{{ $document->jenis_kelamin_anak }}</p>
                        </div>
                        {{-- End Jenis Kelamin Anak --}}

                        {{-- NO Akta Kelahiran --}}
                        <div class="mb-3">
                            <span class="preview-label">NO Akta Kelahiran:</span>
                            <p>{{ $document->nomor_akta_kelahiran }}</p>
                        </div>
                        {{-- End NO Akta Kelahiran --}}

                        {{-- Tanggal Terbit --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Terbit:</span>
                            <p>{{ $document->tanggal_terbit }}</p>
                        </div>
                        {{-- End Tanggal Terbit --}}
                        
                        {{-- Kota Terbit --}}
                        <div class="mb-3">
                            <span class="preview-label">Kota Terbit:</span>
                            <p>{{ $document->kota_terbit }}</p>
                        </div>
                        {{-- End Kota Terbit --}}

                    </div>
                </div>
            </div>
            {{-- End Preview Dokumen Pengangkatan Anak --}}
            
            {{-- Preview Data Orang Tua Kandung --}}
            <div class="preview-section">
                <h5 class="mb-3">Data Orang Tua Kandung</h5>
                <div class="row">
                    <div class="col-md-6">

                        {{-- NIK Ibu Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">NIK Ibu Kandung:</span>
                            <p>{{ $document->nik_ibu_kandung }}</p>
                        </div>
                        {{-- End NIK Ibu Kandung --}}

                        {{-- Nama Lengkap Ibu Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Lengkap Ibu Kandung:</span>
                            <p>{{ $document->nama_lengkap_ibu_kandung }}</p>
                        </div>
                        {{-- End Nama Lengkap Ibu Kandung --}}

                        {{-- Tanggal Lahir Ibu Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Lahir:</span>
                            <p>{{ $document->tanggal_lahir_ibu_kandung }}</p>
                        </div>
                        {{-- End Tanggal Lahir Ibu Kandung --}}

                        {{-- Tempat Lahir Ibu Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Tempat Lahir:</span>
                            <p>{{ $document->tempat_lahir_ibu_kandung }}</p>
                        </div>
                        {{-- End Tempat Lahir Ibu Kandung --}}

                        {{-- Kewarganegaraan Ibu Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Kewarganegaraan:</span>
                            <p>{{ $document->kewarganegaraan_ibu_kandung }}</p>
                        </div>
                        {{-- End Kewarganegaraan Ibu Kandung --}}

                        {{-- NIK Ayah Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">NIK Ayah Kandung:</span>
                            <p>{{ $document->nik_ayah_kandung }}</p>
                        </div>
                        {{-- End NIK Ayah Kandung --}}

                        {{-- Nama Lengkap Ayah Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Lengkap Ayah Kandung:</span>
                            <p>{{ $document->nama_lengkap_ayah_kandung }}</p>
                        </div>
                        {{-- End Nama Lengkap Ayah Kandung --}}

                        {{-- Tanggal Lahir Ayah Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Lahir:</span>
                            <p>{{ $document->tanggal_lahir_ayah_kandung }}</p>
                        </div>
                        {{-- End Tanggal Lahir Ayah Kandung --}}

                        {{-- Tempat Lahir Ayah Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Tempat Lahir:</span>
                            <p>{{ $document->tempat_lahir_ayah_kandung }}</p>
                        </div>
                        {{-- End Tempat Lahir Ayah Kandung --}}

                        {{-- Kewarganegaraan Ayah Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Kewarganegaraan:</span>
                            <p>{{ $document->kewarganegaraan_ayah_kandung }}</p>
                        </div>
                        {{-- End Kewarganegaraan Ayah Kandung --}}

                        {{-- No Akta Perkawinan Kandung --}}
                        <div class="mb-3">
                            <span class="preview-label">Nomor Akta Perkawinan:</span>
                            <p>{{ $document->nomor_akta_perkawinan_kandung }}</p>
                        </div>
                        {{-- End No Akta Perkawinan Kandung --}}

                    </div>
                </div>
            </div>
            {{-- End Preview Data Orang Tua Kandung --}}

            {{-- Preview Data Orang Tua Angkat --}}
            <div class="preview-section">
                <h5 class="mb-3">Data Orang Tua Angkat</h5>
                <div class="row">
                    <div class="col-md-6">

                        {{-- NIK Ibu Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">NIK Ibu Angkat:</span>
                            <p>{{ $document->nik_ibu_angkat }}</p>
                        </div>
                        {{-- End NIK Ibu Angkat --}}

                        {{-- Nama Lengkap Ibu Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Lengkap Ibu Angkat:</span>
                            <p>{{ $document->nama_lengkap_ibu_angkat }}</p>
                        </div>
                        {{-- End Nama Lengkap Ibu Angkat --}}

                        {{-- Tanggal Lahir Ibu Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Lahir:</span>
                            <p>{{ $document->tanggal_lahir_ibu_angkat }}</p>
                        </div>
                        {{-- End Tanggal Lahir Ibu Angkat --}}

                        {{-- Tempat Lahir Ibu Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Tempat Lahir:</span>
                            <p>{{ $document->tempat_lahir_ibu_angkat }}</p>
                        </div>
                        {{-- End Tempat Lahir Ibu Angkat --}}

                        {{-- Kewarganegaraan Ibu Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Kewarganegaraan:</span>
                            <p>{{ $document->kewarganegaraan_ibu_angkat }}</p>
                        </div>
                        {{-- End Kewarganegaraan Ibu Angkat --}}

                        {{-- NIK Ayah Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">NIK Ayah Angkat:</span>
                            <p>{{ $document->nik_ayah_angkat }}</p>
                        </div>
                        {{-- End NIK Ayah Angkat --}}

                        {{-- Nama Lengkap Ayah Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Lengkap Ayah Angkat:</span>
                            <p>{{ $document->nama_lengkap_ayah_angkat }}</p>
                        </div>
                        {{-- End Nama Lengkap Ayah Angkat --}}

                        {{-- Tanggal Lahir Ayah Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Lahir:</span>
                            <p>{{ $document->tanggal_lahir_ayah_angkat }}</p>
                        </div>
                        {{-- End Tanggal Lahir Ayah Angkat --}}

                        {{-- Tempat Lahir Ayah Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Tempat Lahir:</span>
                            <p>{{ $document->tempat_lahir_ayah_angkat }}</p>
                        </div>
                        {{-- End Tempat Lahir Ayah Angkat --}}

                        {{-- Kewarganegaraan Ayah Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Kewarganegaraan:</span>
                            <p>{{ $document->kewarganegaraan_ayah_angkat }}</p>
                        </div>
                        {{-- End Kewarganegaraan Ayah Angkat --}}

                        {{-- No Akta Perkawinan Angkat --}}
                        <div class="mb-3">
                            <span class="preview-label">Nomor Akta Perkawinan:</span>
                            <p>{{ $document->nomor_akta_perkawinan_angkat }}</p>
                        </div>
                        {{-- End No Akta Perkawinan Angkat --}}

                    </div>
                </div>
            </div>
            {{-- End Preview Data Orang Tua Angkat --}}

            {{-- Dokumen Pendukung --}}
            <div class="preview-section">
                <h5 class="mb-3">Dokumen Pendukung</h5>
                <div class="row">

                    {{-- Fetch Dokumen Akta Perkawinan Angkat --}}
                    @if($document->akta_perkawinan_angkat)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">Akta Perkawinan Ortu Angkat:</span>
                        <p>
                            <a href="{{ Storage::url($document->akta_perkawinan_angkat) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                            </a>
                        </p>
                    </div>
                    @endif
                    {{-- End Fetch Dokumen Akta Perkawinan Angkat --}}

                    {{-- Fetch Dokumen Akta Perkawinan Orang Tua Kandung --}}
                    @if($document->akta_perkawinan_kandung)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">Akta Perkawinan Ortu Kandung:</span>
                        <p>
                            <a href="{{ Storage::url($document->akta_perkawinan_kandung) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                            </a>
                        </p>
                    </div>
                    @endif
                    {{-- End Fetch Dokumen Akta Perkawinan Orang Tua Kandung --}}

                    {{-- Fetch Dokumen Akta Perkawinan Orang Tua Angkat --}}
                    @if($document->akta_kelahiran_anak)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">Akta Kelahiran Anak:</span>
                        <p>
                            <a href="{{ Storage::url($document->akta_kelahiran_anak) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                            </a>
                        </p>
                    </div>
                    @endif
                    {{-- End Fetch Dokumen Akta Perkawinan Orang Tua Angkat --}}

                    {{-- Fetch KTP Pemohon --}}
                    @if($document->dataPemohon->ktp_pemohon)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">KTP Pemohon:</span>
                        <p>
                            <a href="{{ Storage::url($document->dataPemohon->ktp_pemohon) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-image"></i> Lihat KTP
                            </a>
                        </p>
                    </div>
                    @endif
                    {{-- End Fetch KTP Pemohon --}}

                </div>
                
                <div class="row mt-3">

                    {{-- Fetch Tanda Tangan Digital --}}
                    @if($document->dataPemohon->tanda_tangan_digital)
                    <div class="col-md-6 mb-3">
                        <span class="preview-label">Tanda Tangan Digital:</span>
                        <p><img src="{{ Storage::url($document->dataPemohon->tanda_tangan_digital) }}" 
                                alt="Tanda Tangan" class="img-fluid" style="max-width: 200px; border: 1px solid #ddd;" /></p>
                    </div>
                    @endif
                    {{-- End Fetch Tanda Tangan Digital --}}

                    {{-- Fetch Foto Selfie Pemohon --}}
                    @if($document->dataPemohon->foto_selfie)
                    <div class="col-md-6 mb-3">
                        <span class="preview-label">Foto Selfie Pemohon:</span>
                        <p><img src="{{ Storage::url($document->dataPemohon->foto_selfie) }}" 
                                alt="Selfie" class="img-fluid" style="max-width: 200px; border: 1px solid #ddd;" /></p>
                    </div>
                    @endif
                    {{-- End Fetch Foto Selfie Pemohon --}}
                    
                </div>
            </div>
            {{-- End Dokumen Pendukung --}}

            {{-- Respon Admin --}}
            <div class="preview-section">
                <h5 class="mb-3">Informasi Tambahan</h5>
                <div class="mb-3">
                    <span class="preview-label">Respon Admin:</span>
                    <p>{{ $log->respon ?? 'Belum ada respon dari admin.' }}</p>
                </div>
            </div>
            {{-- End Respon Admin --}}

            {{-- Tombol Kembali --}}
            <div class="text-end mt-4">
                <a href="{{ route('log.sisduk.index') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Log
                </a>
            </div>
            {{-- End Tombol Kembali --}}

        </div>
    </div>

    {{-- BootStrap JavaScript --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    {{-- End BootStrap JavaScript --}}

    {{-- AOS JavaScript --}}
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    {{-- End AOS JavaScript --}}
</body>

</html>