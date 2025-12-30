<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Dokumen Perubahan Akta Perkawinan</title>
    <!-- Bootstrap CSS (v5.3) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
    <style>
        /* Masukkan style yang sama seperti di log.blade.php */
        /* ... */

        .document-preview {
            background-color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .preview-header {
            border-bottom: 2px solid #1a8754;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }

        .preview-section {
            margin-bottom: 1.5rem;
        }

        .preview-label {
            font-weight: 600;
            color: #1a8754;
        }
    </style>
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body>

    <div class="container py-5">
        <div class="header-section fade-in">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="page-title mb-0">Preview Dokumen Perubahan Akta Perkawinan</h1>
                    <p class="text-white-50 mb-md-0">Detail Permohonan Dokumen Perubahan Akta Perkawinan</p>
                </div>
                <div class="col-md-6">
                    <div class="nav-buttons text-md-end mt-3 mt-md-0">
                        <a href="{{ route('log.sisduk.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Log
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="document-preview fade-in-delay-1">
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

            {{-- Preview Dokumen Perubahan Akta Perkawinan --}}
            <div class="preview-section">
                <h5 class="mb-3">Data Perubahan Akta Perkawinan</h5>
                <div class="row">
                    <div class="col-md-6">

                        {{-- Alasan Perubahan --}}
                        <div class="mb-3">
                            <span class="preview-label">Alasan Perubahan:</span>
                            <p>{{ $document->alasan_perubahan }}</p>
                        </div>
                        {{-- End Alasan Perubahan --}}

                    </div>
                </div>
            </div>
            {{-- End Preview Dokumen Perubahan Akta Perkawinan --}}

            {{-- Data Saksi --}}
            @if (isset($document->dataSaksi))
                <div class="preview-section">
                    <h5 class="mb-3">Data Saksi</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="preview-label">Nama Saksi:</span>
                                <p>{{ $document->dataSaksi->nama_lengkap_saksi }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="preview-label">NIK Saksi:</span>
                                <p>{{ $document->dataSaksi->no_nik_saksi }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <span class="preview-label">Kewarganegaraan Saksi:</span>
                                <p>{{ $document->dataSaksi->kewarganegaraan_saksi }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            {{-- End Data Saksi --}}

            {{-- Data Vaiidasi --}}
            @if (isset($document->dataValidasi))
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

                    @if ($document->kartu_keluarga_pasutri)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">Kartu Keluarga Hubungan:</span>
                            <p>
                                <a href="{{ Storage::url($document->kartu_keluarga_pasutri) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                                </a>
                            </p>
                        </div>
                    @endif

                    @if ($document->penetapan_pengadilan_perkawinan)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">Dokumen Penetapan Pengadilan:</span>
                            <p>
                                <a href="{{ Storage::url($document->penetapan_pengadilan_perkawinan) }}"
                                    target="_blank" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                                </a>
                            </p>
                        </div>
                    @endif

                    @if ($document->akta_perkawinan)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">Akta Perkawinan:</span>
                            <p>
                                <a href="{{ Storage::url($document->akta_perkawinan) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-pdf"></i> Lihat Dokumen
                                </a>
                            </p>
                        </div>
                    @endif

                    @if ($document->ktp_istri)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">KTP Istri:</span>
                            <p>
                                <a href="{{ Storage::url($document->ktp_istri) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat Dokumen {{-- Gunakan icon image bukan pdf --}}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if ($document->ktp_suami)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">KTP Suami:</span>
                            <p>
                                <a href="{{ Storage::url($document->ktp_suami) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat Dokumen {{-- Gunakan icon image bukan pdf --}}
                                </a>
                            </p>
                        </div>
                    @endif

                    @if ($document->dataPemohon->ktp_pemohon)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">KTP Pemohon:</span>
                            <p>
                                <a href="{{ Storage::url($document->dataPemohon->ktp_pemohon) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat KTP
                                </a>
                            </p>
                        </div>
                    @endif

                    @if (isset($document->dataSaksi) && $document->dataSaksi->ktp_saksi)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">KTP Saksi:</span>
                            <p>
                                <a href="{{ Storage::url($document->dataSaksi->ktp_saksi) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat KTP Saksi
                                </a>
                            </p>
                        </div>
                    @endif

                    @if (isset($document->dataValidasi) && $document->dataValidasi->kk_hubungan)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">Kartu Keluarga Pemohon:</span>
                            <p>
                                <a href="{{ Storage::url($document->dataValidasi->kk_hubungan) }}" target="_blank"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat Dokumen
                                </a>
                            </p>
                        </div>
                    @endif

                    @if (isset($document->perubahanAktaPerkawinan) && $document->perubahanAktaPerkawinan->ktp_suami)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">KTP Suami:</span>
                            <p>
                                <a href="{{ Storage::url($document->perubahanAktaPerkawinan->ktp_suami) }}"
                                    target="_blank" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat Dokumen
                                </a>
                            </p>
                        </div>
                    @endif

                    @if (isset($document->perubahanAktaPerkawinan) && $document->perubahanAktaPerkawinan->ktp_istri)
                        <div class="col-md-4 mb-3">
                            <span class="preview-label">KTP Suami:</span>
                            <p>
                                <a href="{{ Storage::url($document->perubahanAktaPerkawinan->ktp_istri) }}"
                                    target="_blank" class="btn btn-sm btn-primary">
                                    <i class="bi bi-file-earmark-image"></i> Lihat Dokumen
                                </a>
                            </p>
                        </div>
                    @endif
                    {{-- End Dokumen Perubahan Akta Perkawinan --}}

                </div>

                <div class="row mt-3">
                    @if ($document->dataPemohon->tanda_tangan_digital)
                        <div class="col-md-6 mb-3">
                            <span class="preview-label">Tanda Tangan Digital:</span>
                            <p><img src="{{ Storage::url($document->dataPemohon->tanda_tangan_digital) }}"
                                    alt="Tanda Tangan" class="img-fluid"
                                    style="max-width: 200px; border: 1px solid #ddd;" /></p>
                        </div>
                    @endif

                    @if ($document->dataPemohon->foto_selfie)
                        <div class="col-md-6 mb-3">
                            <span class="preview-label">Foto Selfie Pemohon:</span>
                            <p><img src="{{ Storage::url($document->dataPemohon->foto_selfie) }}" alt="Selfie"
                                    class="img-fluid" style="max-width: 200px; border: 1px solid #ddd;" /></p>
                        </div>
                    @endif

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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

    <!-- AOS JavaScript -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
</body>

</html>
