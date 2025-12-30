<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Akta Perkawinan</title>
    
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
                    <h1 class="page-title mb-0">Preview Akta Perkawinan</h1>
                    <p class="text-white-50 mb-md-0">Detail Permohonan Akta Perkawinan</p>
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

            {{-- Preview Akta Perkawinan --}}
            <div class="preview-section">
                <h5 class="mb-3">Data Akta Perkawinan</h5>
                <div class="row">
                    <div class="col-md-6">

                        {{-- Nama Suami --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Suami:</span>
                            <p>{{ $document->nama_suami }}</p>
                        </div>
                        {{-- End Nama Suami --}}

                        {{-- NO KTP Suami --}}
                        <div class="mb-3">
                            <span class="preview-label">NO KTP Suami:</span>
                            <p>{{ $document->no_ktp_suami }}</p>
                        </div>
                        {{-- End NO KTP Suami --}}

                        {{-- NO KK Suami --}}
                        <div class="mb-3">
                            <span class="preview-label">NO KK Suami:</span>
                            <p>{{ $document->no_kk_suami }}</p>
                        </div>
                        {{-- End NO KK Suami --}}

                        {{-- Nama Istri --}}
                        <div class="mb-3">
                            <span class="preview-label">Nama Istri:</span>
                            <p>{{ $document->nama_istri }}</p>
                        </div>
                        {{-- End Nama Istri --}}

                        {{-- NO KTP IStri --}}
                        <div class="mb-3">
                            <span class="preview-label">NO KTP Istri:</span>
                            <p>{{ $document->no_ktp_istri }}</p>
                        </div>
                        {{-- End NO KTP Istri --}}

                        {{-- NO KK Istri --}}
                        <div class="mb-3">
                            <span class="preview-label">NO KK Istri:</span>
                            <p>{{ $document->no_kk_istri }}</p>
                        </div>
                        {{-- End NO KK Istri --}}

                        {{-- Tanggal Menikah --}}
                        <div class="mb-3">
                            <span class="preview-label">Tanggal Pernikahan:</span>
                            <p>{{ $document->tanggal_menikah }}</p>
                        </div>
                        {{-- End Tanggal Menikah --}}
                        
                        {{-- Tempat Menikah --}}
                        <div class="mb-3">
                            <span class="preview-label">Tempat Pernikahan:</span>
                            <p>{{ $document->tempat_menikah }}</p>
                        </div>
                        {{-- End Tempat Menikah --}}

                    </div>
                </div>
            </div>
            {{-- End Preview Akta Kematian --}}
            
            {{-- Data Saksi --}}
            @if(isset($document->dataSaksi))
            <div class="preview-section">
                <h5 class="mb-3">Data Saksi</h5>
                <div class="row">

                    {{-- Fetch Nama Saksi --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Nama Saksi:</span>
                            <p>{{ $document->dataSaksi->nama_lengkap_saksi }}</p>
                        </div>
                    </div>
                    {{-- End Fetch Nama Saksi --}}

                    {{-- Fetch NIK Saksi --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">NIK Saksi:</span>
                            <p>{{ $document->dataSaksi->no_nik_saksi }}</p>
                        </div>
                    </div>
                    {{-- End Fetch NIK Saksi --}}

                    {{-- Fetch Kewarganegaraan Saksi --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Kewarganegaraan Saksi:</span>
                            <p>{{ $document->dataSaksi->kewarganegaraan_saksi }}</p>
                        </div>
                    </div>
                    {{-- End Fetch Kewarganegaraan Saksi --}}

                </div>
            </div>
            @endif
            {{-- End Data Saksi --}}

            {{-- Data Vaiidasi --}}
            @if(isset($document->dataValidasi))
            <div class="preview-section">
                <h5 class="mb-3">Data Validasi</h5>
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <span class="preview-label">Hubungan:</span>
                            <p>{{ $document->dataValidasi->hubungan_pemohon }}</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif
            {{-- End Data Validasi --}}

            {{-- Dokumen Pendukung --}}
            <div class="preview-section">
                <h5 class="mb-3">Dokumen Pendukung</h5>
                <div class="row">

                    {{-- Fetch Dokumen Pernikahan --}}
                    @if($document->dokumen_menikah)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">Dokumen Pernikahan:</span>
                        <p>
                            <a href="{{ Storage::url($document->dokumen_menikah) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                            </a>
                        </p>
                    </div>
                    @endif
                    {{-- End Fetch Dokumen Pernikahan --}}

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

                    {{-- Fetch KTP Saksi --}}
                    @if(isset($document->dataSaksi) && $document->dataSaksi->ktp_saksi)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">KTP Saksi:</span>
                        <p>
                            <a href="{{ Storage::url($document->dataSaksi->ktp_saksi) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-image"></i> Lihat KTP Saksi
                            </a>
                        </p>
                    </div>
                    @endif
                    {{-- End Fetch KTP Saksi --}}

                    @if(isset($document->dataValidasi) && $document->dataValidasi->kk_hubungan)
                    <div class="col-md-4 mb-3">
                        <span class="preview-label">Kartu Keluarga Hubungan:</span>
                        <p>
                            <a href="{{ Storage::url($document->dataValidasi->kk_hubungan) }}" target="_blank" class="btn btn-sm btn-primary">
                                <i class="bi bi-file-earmark-image"></i> Lihat Kartu Keluarga Hubungan
                            </a>
                        </p>
                    </div>
                    @endif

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