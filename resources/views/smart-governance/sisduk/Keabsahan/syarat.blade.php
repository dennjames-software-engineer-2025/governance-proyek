<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Syarat Pengajuan Keabsahan - Tech Desa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1a8754;
            --primary-dark: #146c43;
            --primary-light: #d1e7dd;
            --accent-color: #ffc107;
            --dark-color: #212529;
            --light-color: #f8f9fa;
        }

        .bg-primary-custom {
            background-color: var(--primary-color);
        }

        .text-primary-custom {
            color: var(--primary-color);
        }

        .border-start-primary {
            border-left: 5px solid var(--primary-color);
        }

        .bg-primary-light {
            background-color: var(--primary-light);
        }

        .text-primary-dark {
            color: var(--primary-dark);
        }

        .doc-thumbnail {
            width: 100px;
            height: 70px;
            object-fit: cover;
            cursor: pointer;
            border: 2px solid var(--primary-light);
            border-radius: 6px;
            transition: all 0.3s ease;
        }

        .doc-thumbnail:hover {
            border-color: var(--primary-color);
            transform: scale(1.05);
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-4">
        <div class="bg-primary-custom text-white text-center p-4 rounded shadow-sm mb-4">
            <h1 class="mb-2">Syarat Pengajuan Keabsahan Dokumen</h1>
            <p class="mb-0">Persiapkan dokumen-dokumen berikut sebelum mengisi formulir</p>
        </div>

        {{-- Tabel Data Pemohon --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-user fs-4"></i>
                    </div>

                    {{-- Judul Tabel --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Data Pemohon</h5>
                    {{-- End Judul Tabel --}}

                </div>
                <ul class="list-unstyled">

                    {{-- List KTP --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Kartu Tanda Penduduk (KTP)</h6>
                            <p class="text-muted mb-2">KTP asli pemohon yang masih berlaku</p>
                            <img src="/img/fotoktp.jpeg" alt="Contoh KTP" class="doc-thumbnail mb-2"
                                data-bs-toggle="modal" data-bs-target="#ktpModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End List KTP --}}

                    {{-- List KK --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Kartu Keluarga (KK)</h6>
                            <p class="text-muted mb-2">Fotokopi Kartu Keluarga yang masih berlaku</p>
                            <img src="/img/fotokk.jpg" alt="Contoh KK" class="doc-thumbnail mb-2" data-bs-toggle="modal"
                                data-bs-target="#kkModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End List KK --}}

                    {{-- List Nomor WA --}}
                    <li class="d-flex">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Nomor Telepon Aktif</h6>
                            <p class="text-muted mb-0">Nomor HP/WhatsApp yang dapat dihubungi untuk konfirmasi</p>
                        </div>
                    </li>
                    {{-- End List Nomor WA --}}

                </ul>
            </div>
        </div>
        {{-- End Tabel Data Pemohon --}}

        {{-- Tabel Data Saksi --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-users fs-4"></i>
                    </div>

                    {{-- Judul Tabel Saksi --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Data Saksi</h5>
                    {{-- End Judul Tabel Saksi --}}

                </div>
                <ul class="list-unstyled">
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>

                        {{-- KTP Saksi --}}
                        <div>
                            <h6 class="mb-1">Kartu Tanda Penduduk (KTP) Saksi </h6>
                            <p class="text-muted mb-2">Fotokopi KTP saksi pertama yang masih berlaku</p>
                            <img src="/img/fotoktp.jpeg" alt="Contoh KTP" class="doc-thumbnail mb-2"
                                data-bs-toggle="modal" data-bs-target="#ktpModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                        {{-- End KTP Saksi --}}

                    </li>

                    {{-- Data Lengkap Saksi --}}
                    <li class="d-flex">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Data Lengkap Saksi</h6>
                            <p class="text-muted mb-0">Informasi lengkap meliputi nama, NIK, tempat dan tanggal lahir,
                                pekerjaan, serta alamat saksi</p>
                        </div>
                    </li>
                    {{-- End Data Lengkap Saksi --}}

                </ul>
            </div>
        </div>
        {{-- End Tabel Data Saksi --}}

        {{-- Dokumen Legalisir - Akta Kelahiran --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-user fs-4"></i>
                    </div>

                    {{-- Judul Tabel --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Akta Kelahiran</h5>
                    {{-- End Judul Tabel --}}

                </div>
                <ul class="list-unstyled">

                    {{-- Akta Kelahiran --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Akta Kelahiran</h6>
                            <p class="text-muted mb-2">Dokumen Akta Kelahiran yang sudah SAH</p>
                            <img src="/img/kutipanaktakelahiran.jpg" alt="Contoh KK" class="doc-thumbnail mb-2" data-bs-toggle="modal"
                                data-bs-target="#KelahiranModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End Akta Kelahiran --}}

                </ul>
            </div>
        </div>
        {{-- End Dokumen Legalisir - Akta Kelahiran --}}

        {{-- Dokumen Legalisir - Akta Kematian --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-user fs-4"></i>
                    </div>

                    {{-- Judul Tabel --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Akta Kematian</h5>
                    {{-- End Judul Tabel --}}

                </div>
                <ul class="list-unstyled">

                    {{-- Akta Kematian --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Akta Kematian</h6>
                            <p class="text-muted mb-2">Dokumen Akta Kematian yang sudah SAH</p>
                            <img src="/img/kutipanaktakematian.jpg" alt="Contoh KK" class="doc-thumbnail mb-2" data-bs-toggle="modal"
                                data-bs-target="#KematianModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End Akta Kematian --}}

                </ul>
            </div>
        </div>
        {{-- End Dokumen Legalisir - Akta Kematian --}}

        {{-- Dokumen Legalisir - Akta Perceraian --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-user fs-4"></i>
                    </div>

                    {{-- Judul Tabel --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Akta Perceraian</h5>
                    {{-- End Judul Tabel --}}

                </div>
                <ul class="list-unstyled">

                    {{-- Akta Perceraian --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Akta Perceraian</h6>
                            <p class="text-muted mb-2">Dokumen Akta Perceraian yang sudah SAH</p>
                            <img src="/img/kutipanaktaperceraian.jpg" alt="Contoh KK" class="doc-thumbnail mb-2" data-bs-toggle="modal"
                                data-bs-target="#PerceraianModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End Akta Perceraian --}}

                </ul>
            </div>
        </div>
        {{-- End Dokumen Legalisir - Akta Perceraian --}}

        {{-- Dokumen Legalisir - Akta Perkawinan --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-user fs-4"></i>
                    </div>

                    {{-- Judul Tabel --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Akta Perkawinan</h5>
                    {{-- End Judul Tabel --}}

                </div>
                <ul class="list-unstyled">

                    {{-- Akta Kelahiran --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Akta Perkawinan</h6>
                            <p class="text-muted mb-2">Dokumen Akta Perkawinan yang sudah SAH</p>
                            <img src="/img/kutipanaktaperkawinan.jpg" alt="Contoh KK" class="doc-thumbnail mb-2" data-bs-toggle="modal"
                                data-bs-target="#PerkawinanModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End Akta Perkawinan --}}

                </ul>
            </div>
        </div>
        {{-- End Dokumen Legalisir - Akta Perkawinan --}}

        {{-- Dokumen Legalisir - Kartu Keluarga --}}
        <div class="card border-0 border-start-primary shadow-sm mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="bg-primary-light text-primary-custom rounded-circle p-3 me-3 d-flex align-items-center justify-content-center"
                        style="width: 50px; height: 50px;">
                        <i class="fas fa-user fs-4"></i>
                    </div>

                    {{-- Judul Tabel --}}
                    <h5 class="card-title text-primary-dark mb-0 fw-bold">Kartu Keluarga</h5>
                    {{-- End Judul Tabel --}}

                </div>
                <ul class="list-unstyled">

                    {{-- Akta Kelahiran --}}
                    <li class="d-flex mb-3 pb-3 border-bottom">
                        <div class="text-primary-custom me-3 pt-1">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div>
                            <h6 class="mb-1">Kartu Keluarga</h6>
                            <p class="text-muted mb-2">Dokumen Kartu Keluarga yang sudah SAH</p>
                            <img src="/img/fotokk.jpg" alt="Contoh KK" class="doc-thumbnail mb-2" data-bs-toggle="modal"
                                data-bs-target="#kkModal">
                            <span class="badge bg-primary-light text-primary-dark ms-2">Klik untuk memperbesar</span>
                        </div>
                    </li>
                    {{-- End Kartu Keluarga  --}}

                </ul>
            </div>
        </div>
        {{-- End Dokumen Legalisir - Kartu Keluarga --}}

        {{-- Footer --}}
        <div class="alert alert-light bg-primary-light border-0 d-flex p-3 rounded shadow-sm mb-4">
            <div class="text-primary-custom me-3 fs-5">
                <i class="fas fa-info-circle"></i>
            </div>
            <div class="text-primary-dark">
                Semua dokumen asli akan diverifikasi pada saat pengambilan akta perkawinan. Pastikan data yang diisi
                pada
                formulir sesuai dengan dokumen asli untuk menghindari penolakan.
            </div>
        </div>
        {{-- End Footer --}}

        {{-- Button ke Form --}}
        <div class="text-center btn-status mb-5">
            <button class="btn btn-outline-danger" onclick="window.location.href='{{ route('berandasisduk') }}'">
                <i class="fas fa-times-circle me-1"></i> Beranda SISDUK
            </button>
            <button class="btn btn-success me-3" onclick="window.location.href='{{ route('keabsahan.form') }}'">
                <i class="fas fa-check-circle me-1"></i> Sudah Lengkap
            </button>
        </div>
        {{-- End Button ke Form --}}

    </div>

    {{-- Modal Zoom KTP --}}
    <div class="modal fade" id="ktpModal" tabindex="-1" aria-labelledby="ktpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                {{-- Title Zoom --}}
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="ktpModalLabel">Contoh KTP</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                {{-- End Title Zoom --}}

                {{-- Gambar Zoom --}}
                <div class="modal-body text-center p-0">
                    <img src="/img/fotoktp.jpeg" alt="Contoh KTP Full" class="img-fluid">
                </div>
                {{-- End Gambar Zoom --}}

                {{-- Deskripsi Gambar Zoom --}}
                <div class="modal-footer">
                    <div class="text-muted small me-auto">
                        <i class="fas fa-info-circle me-1"></i> Pastikan KTP jelas dan masih berlaku
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                {{-- End Deskripsi Gambar Zoom --}}

            </div>
        </div>
    </div>
    {{-- End Modal Zoom KTP --}}

    {{-- Modal Zoom Kartu Keluarga --}}
    <div class="modal fade" id="kkModal" tabindex="-1" aria-labelledby="kkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                {{-- Judul Gambar Zoom --}}
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="kkModalLabel">Contoh Kartu Keluarga</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                {{-- End Judul Gambar Zoom --}}

                {{-- Gambar Zoom --}}
                <div class="modal-body text-center p-0">
                    <img src="/img/fotokk.jpg" alt="Contoh KK Full" class="img-fluid">
                </div>
                {{-- End Gambar Zoom --}}

                {{-- Deskripsi Gambar Zoom --}}
                <div class="modal-footer">
                    <div class="text-muted small me-auto">
                        <i class="fas fa-info-circle me-1"></i> Pastikan semua informasi pada KK terlihat jelas
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                {{-- End Deskripsi Gambar Zoom --}}

            </div>
        </div>
    </div>
    {{-- End Modal Zoom Kartu Keluarga --}}

    {{-- Modal Zoom Akta Kelahiran --}}
    <div class="modal fade" id="KelahiranModal" tabindex="-1" aria-labelledby="kkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                {{-- Judul Gambar Zoom --}}
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="kkModalLabel">Contoh Akta Kelahiran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                {{-- End Judul Gambar Zoom --}}

                {{-- Gambar Zoom --}}
                <div class="modal-body text-center p-0">
                    <img src="/img/kutipanaktakelahiran.jpg" alt="Contoh KK Full" class="img-fluid">
                </div>
                {{-- End Gambar Zoom --}}

                {{-- Deskripsi Gambar Zoom --}}
                <div class="modal-footer">
                    <div class="text-muted small me-auto">
                        <i class="fas fa-info-circle me-1"></i> Pastikan semua informasi pada Akta Kelahiran terlihat jelas
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                {{-- End Deskripsi Gambar Zoom --}}

            </div>
        </div>
    </div>
    {{-- End Modal Zoom Akta Kelahiran --}}

    {{-- Modal Zoom Akta Kematian --}}
    <div class="modal fade" id="KematianModal" tabindex="-1" aria-labelledby="kkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                {{-- Judul Gambar Zoom --}}
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="kkModalLabel">Contoh Akta Kematian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                {{-- End Judul Gambar Zoom --}}

                {{-- Gambar Zoom --}}
                <div class="modal-body text-center p-0">
                    <img src="/img/kutipanaktakematian.jpg" alt="Contoh KK Full" class="img-fluid">
                </div>
                {{-- End Gambar Zoom --}}

                {{-- Deskripsi Gambar Zoom --}}
                <div class="modal-footer">
                    <div class="text-muted small me-auto">
                        <i class="fas fa-info-circle me-1"></i> Pastikan semua informasi pada Akta Kematian terlihat jelas
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                {{-- End Deskripsi Gambar Zoom --}}

            </div>
        </div>
    </div>
    {{-- End Modal Zoom Akta Kematian --}}

    {{-- Modal Zoom Akta Perceraian --}}
    <div class="modal fade" id="PerceraianModal" tabindex="-1" aria-labelledby="kkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                {{-- Judul Gambar Zoom --}}
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="kkModalLabel">Contoh Akta Kematian</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                {{-- End Judul Gambar Zoom --}}

                {{-- Gambar Zoom --}}
                <div class="modal-body text-center p-0">
                    <img src="/img/kutipanaktaperceraian.jpg" alt="Contoh KK Full" class="img-fluid">
                </div>
                {{-- End Gambar Zoom --}}

                {{-- Deskripsi Gambar Zoom --}}
                <div class="modal-footer">
                    <div class="text-muted small me-auto">
                        <i class="fas fa-info-circle me-1"></i> Pastikan semua informasi pada Akta Perceraian terlihat jelas
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                {{-- End Deskripsi Gambar Zoom --}}

            </div>
        </div>
    </div>
    {{-- End Modal Zoom Akta Perceraian --}}

    {{-- Modal Zoom Akta Perkawinan --}}
    <div class="modal fade" id="PerkawinanModal" tabindex="-1" aria-labelledby="kkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                {{-- Judul Gambar Zoom --}}
                <div class="modal-header bg-primary-custom text-white">
                    <h5 class="modal-title" id="kkModalLabel">Contoh Akta Perkawinan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                {{-- End Judul Gambar Zoom --}}

                {{-- Gambar Zoom --}}
                <div class="modal-body text-center p-0">
                    <img src="/img/kutipanaktaperkawinan.jpg" alt="Contoh KK Full" class="img-fluid">
                </div>
                {{-- End Gambar Zoom --}}

                {{-- Deskripsi Gambar Zoom --}}
                <div class="modal-footer">
                    <div class="text-muted small me-auto">
                        <i class="fas fa-info-circle me-1"></i> Pastikan semua informasi pada Akta Perkawinan terlihat jelas
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
                {{-- End Deskripsi Gambar Zoom --}}

            </div>
        </div>
    </div>
    {{-- End Modal Zoom Akta Perkawinan --}}

    {{-- Bootstrap Bundle with Popper --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    {{-- End --}}

</body>

</html>
