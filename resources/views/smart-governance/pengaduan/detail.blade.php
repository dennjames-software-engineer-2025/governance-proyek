<!DOCTYPE html>
<html lang="en">

{{-- kode detail.blade.php --}}

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Pengaduan Desa</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>

<style>
    :root {
        --primary-color: #1a8754;
        --primary-dark: #146c43;
        --primary-light: #d1e7dd;
        --accent-color: #ffc107;
        --dark-color: #212529;
        --light-color: #f8f9fa;
        --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        --transition: all 0.3s ease;
    }

    body {
        background-color: var(--light-color);
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    /* Header styling */
    .header-section {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 2rem;
        border-radius: 12px;
        box-shadow: var(--shadow);
        margin-bottom: 2rem;
    }

    .page-title {
        color: white;
        font-weight: 600;
    }

    .text-white-50 {
        opacity: 0.8;
    }

    /* Card styling */
    .card {
        border: none;
        box-shadow: var(--shadow);
        border-radius: 12px;
        overflow: hidden;
        transition: var(--transition);
    }

    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }

    .card-header {
        font-weight: 600;
        border-bottom: none;
        padding: 1.25rem 1.5rem;
    }

    .card-header.bg-primary {
        background: var(--primary-color) !important;
        color: white;
    }

    .card-header.bg-success {
        background: var(--primary-color) !important;
        color: white;
    }

    .card-body {
        padding: 1.5rem;
    }

    /* Table styling */
    .table-borderless td {
        padding: 0.75rem 0;
        border: none;
        vertical-align: middle;
    }

    .table-borderless td:first-child {
        color: var(--dark-color);
        font-weight: 500;
    }

    /* Button styling */
    .btn-primary {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        border-radius: 8px;
        font-weight: 500;
        padding: 0.5rem 1.5rem;
        transition: var(--transition);
    }

    .btn-primary:hover,
    .btn-primary:focus {
        background-color: var(--primary-dark);
        border-color: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(26, 135, 84, 0.3);
    }

    .btn-sm {
        padding: 0.375rem 1rem;
        font-size: 0.875rem;
    }

    /* Status badges */
    .status-badge {
        font-weight: 500;
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.875rem;
    }

    .status-proses {
        background-color: var(--accent-color);
        color: var(--dark-color);
    }

    .status-selesai {
        background-color: var(--primary-color);
        color: white;
    }

    .status-ditolak {
        background-color: #dc3545;
        color: white;
    }

    /* Content styling */
    .bg-light {
        background-color: var(--primary-light) !important;
        border-left: 4px solid var(--primary-color);
        border-radius: 8px;
    }

    /* File cards */
    .file-card {
        transition: var(--transition);
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 1.5rem;
        text-align: center;
        background: white;
    }

    .file-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }

    .file-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
    }

    .bi-file-earmark-pdf {
        color: #dc3545;
    }

    .bi-file-earmark-word {
        color: #007bff;
    }

    .bi-file-earmark-excel {
        color: #198754;
    }

    .bi-image {
        color: #fd7e14;
    }

    .bi-card-image {
        color: #198754;
    }

    /* Animation classes */
    .fade-in {
        animation: fadeIn 0.5s ease-in-out;
    }

    .fade-in-delay-1 {
        animation: fadeIn 0.5s ease-in-out 0.1s both;
    }

    .fade-in-delay-2 {
        animation: fadeIn 0.5s ease-in-out 0.2s both;
    }

    .fade-in-delay-3 {
        animation: fadeIn 0.5s ease-in-out 0.3s both;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #6c757d;
    }

    .empty-state i {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        color: var(--primary-color);
    }

    /* Icons styling */
    .bi {
        vertical-align: -0.125em;
    }

    /* Text colors */
    .text-primary {
        color: var(--primary-color) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .header-section {
            padding: 1.5rem;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn-group .btn {
            margin-bottom: 0.25rem;
        }

        .card-body {
            padding: 1rem;
        }

        .table-borderless td:first-child {
            width: 100%;
            font-weight: 600;
            padding-bottom: 0.25rem;
        }

        .table-borderless td:last-child {
            padding-top: 0;
            padding-bottom: 1rem;
        }

        .file-card {
            padding: 1rem;
        }

        .file-icon {
            font-size: 2.5rem;
        }
    }
</style>

<body>
    <div class="container py-5">
        <!-- Header -->
        <div class="header-section fade-in">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="page-title mb-0">
                        <i class="bi bi-file-text me-2"></i>Detail Pengaduan Desa
                    </h1>
                    <p class="text-white-50 mb-0">{{ $pengaduan->pengaduanDesa->judul_pengaduan }} -
                        {{ $pengaduan->dataPemohon->nama_lengkap_pemohon }}</p>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ route('pengaduandesa.log') }}" class="btn btn-primary">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Log
                    </a>
                </div>
            </div>
        </div>

        <!-- Status dan Info Umum -->
        <div class="card mb-4 fade-in-delay-1">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-info-circle me-2"></i>Informasi Pengaduan
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>ID Pengaduan:</strong></td>
                                <td>{{ str_pad($pengaduan->id, 6, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <td><strong>Judul Pengaduan:</strong></td>
                                <td>{{ $pengaduan->pengaduanDesa->judul_pengaduan }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td>
                                    @if ($pengaduan->status == 'Proses')
                                        <span class="badge status-proses">
                                            <i class="bi bi-hourglass-split me-1"></i>{{ $pengaduan->status }}
                                        </span>
                                    @elseif($pengaduan->status == 'Selesai')
                                        <span class="badge status-selesai">
                                            <i class="bi bi-check-circle me-1"></i>{{ $pengaduan->status }}
                                        </span>
                                    @elseif($pengaduan->status == 'Ditolak')
                                        <span class="badge status-ditolak">
                                            <i class="bi bi-x-circle me-1"></i>{{ $pengaduan->status }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Tanggal Pengajuan:</strong></td>
                                <td>
                                    <i class="bi bi-calendar-date me-1"></i>
                                    {{ $pengaduan->created_at->format('d M Y H:i') }}
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Nama Pemohon:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->nama_lengkap_pemohon }}</td>
                            </tr>
                            <tr>
                                <td><strong>NIK:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->nik_pemohon }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Pemohon -->
        <div class="card mb-4 fade-in-delay-2">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>Data Pemohon
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>Nama Lengkap:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->nama_lengkap_pemohon }}</td>
                            </tr>
                            <tr>
                                <td><strong>NIK:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->nik_pemohon }}</td>
                            </tr>
                            <tr>
                                <td><strong>No. KK:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->no_kk_pemohon }}</td>
                            </tr>
                            <tr>
                                <td><strong>Jenis Kelamin:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->jenis_kelamin_pemohon }}</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td width="40%"><strong>No. Telepon:</strong></td>
                                <td>{{ $pengaduan->dataPemohon->no_telepon_pemohon }}</td>
                            </tr>
                            <tr>
                                <td><strong>Alamat:</strong></td>
                                <td>
                                    {{ $pengaduan->dataPemohon->asal_desa_pemohon }},
                                    {{ $pengaduan->dataPemohon->kecamatan }},
                                    {{ $pengaduan->dataPemohon->kabupaten }},
                                    {{ $pengaduan->dataPemohon->provinsi }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Pengaduan -->
        <div class="card mb-4 fade-in-delay-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-chat-text me-2"></i>Detail Pengaduan
                </h5>
            </div>
            <div class="card-body">
                <h6 class="text-primary">
                    <i class="bi bi-file-text me-2"></i>Isi Pengaduan:
                </h6>
                <div class="bg-light p-3 rounded">
                    <p class="mb-0">{!! nl2br(e($pengaduan->pengaduanDesa->isi_pengaduan)) !!}</p>
                </div>
            </div>
        </div>

        <!-- Dokumen Pengaduan -->
        <div class="card mb-4 fade-in-delay-3">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="bi bi-folder2-open me-2"></i>Dokumen Pengaduan
                </h5>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <!-- Dokumen PDF -->
                    <div class="col-lg-4 col-md-6">
                        <div class="file-card">
                            <div class="file-icon text-danger">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </div>
                            <h6 class="fw-bold mb-3">Dokumen Pengaduan</h6>
                            @if ($pengaduan->pengaduanDesa->dokumen_pengaduan)
                                <a href="{{ route('pengaduan.download.dokumen.pengaduan', $pengaduan->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            @else
                                <span class="text-muted fst-italic">Tidak ada dokumen</span>
                            @endif
                        </div>
                    </div>

                    <!-- Foto Pengaduan -->
                    <div class="col-lg-4 col-md-6">
                        <div class="file-card">
                            <div class="file-icon text-info">
                                <i class="bi bi-image"></i>
                            </div>
                            <h6 class="fw-bold mb-3">Foto Pengaduan</h6>
                            @if ($pengaduan->pengaduanDesa->foto_pengaduan)
                                <a href="{{ route('pengaduan.download.foto.pengaduan', $pengaduan->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            @else
                                <span class="text-muted fst-italic">Tidak ada foto</span>
                            @endif
                        </div>
                    </div>

                    <!-- KTP Pemohon -->
                    <div class="col-lg-4 col-md-6">
                        <div class="file-card">
                            <div class="file-icon text-success">
                                <i class="bi bi-card-image"></i>
                            </div>
                            <h6 class="fw-bold mb-3">KTP Pemohon</h6>
                            @if ($pengaduan->dataPemohon->ktp_pemohon)
                                <a href="{{ route('pengaduan.download.ktp', $pengaduan->id) }}"
                                    class="btn btn-sm btn-primary">
                                    <i class="bi bi-download me-1"></i>Download
                                </a>
                            @else
                                <span class="text-muted fst-italic">Tidak ada KTP</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @if ($pengaduan->respon)
            <!-- Respon Admin -->
            <div class="card mb-4 fade-in-delay-2">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-chat-quote me-2"></i>Respon dari Admin
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h6 class="text-primary">
                            <i class="bi bi-chat-text me-2"></i>Pesan Respon:
                        </h6>
                        <div class="bg-light p-3 rounded">
                            <p class="mb-0">{!! nl2br(e($pengaduan->respon)) !!}</p>
                        </div>
                    </div>

                    @if ($pengaduan->updated_at)
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-clock me-1"></i>
                                Direspon pada {{ $pengaduan->updated_at->format('d F Y, H:i') }} WIB
                            </small>
                        </div>
                    @endif

                    <!-- File Respon -->
                    @if ($pengaduan->foto_respon || $pengaduan->dokumen_respon)
                        <div class="mt-4">
                            <h6 class="text-primary mb-3">
                                <i class="bi bi-folder2-open me-2"></i>File Respon:
                            </h6>
                            <div class="row g-3">
                                @if ($pengaduan->foto_respon)
                                    <div class="col-md-6">
                                        <div class="file-card">
                                            <div class="file-icon text-info">
                                                <i class="bi bi-image"></i>
                                            </div>
                                            <h6 class="fw-bold mb-3">Foto Respon</h6>
                                            <a href="{{ route('pengaduan.download.foto', $pengaduan->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-download me-1"></i>Download
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                @if ($pengaduan->dokumen_respon)
                                    <div class="col-md-6">
                                        <div class="file-card">
                                            @php
                                                $extension = pathinfo($pengaduan->dokumen_respon, PATHINFO_EXTENSION);
                                                $iconClass = 'bi-file-earmark';
                                                $colorClass = 'text-secondary';

                                                if (in_array($extension, ['pdf'])) {
                                                    $iconClass = 'bi-file-earmark-pdf';
                                                    $colorClass = 'text-danger';
                                                } elseif (in_array($extension, ['doc', 'docx'])) {
                                                    $iconClass = 'bi-file-earmark-word';
                                                    $colorClass = 'text-primary';
                                                }
                                            @endphp
                                            <div class="file-icon {{ $colorClass }}">
                                                <i class="bi {{ $iconClass }}"></i>
                                            </div>
                                            <h6 class="fw-bold mb-3">Dokumen Respon</h6>
                                            <a href="{{ route('pengaduan.download.dokumen', $pengaduan->id) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-download me-1"></i>Download
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @else
            <!-- Belum Ada Respon -->
            <div class="card fade-in-delay-2">
                <div class="card-body text-center py-5">
                    <div class="empty-state">
                        <i class="bi bi-hourglass-split"></i>
                        <h4 class="mt-3">Menunggu Respon Admin</h4>
                        <p class="text-muted">Pengaduan Anda sedang dalam proses review oleh admin desa. Mohon tunggu
                            beberapa saat.</p>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Enhanced download functionality
        document.querySelectorAll('.btn-primary[href]').forEach(btn => {
            btn.addEventListener('click', function(e) {
                const originalHTML = this.innerHTML;
                this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i>Downloading...';
                this.style.pointerEvents = 'none';

                setTimeout(() => {
                    this.innerHTML = originalHTML;
                    this.style.pointerEvents = 'auto';
                }, 2000);
            });
        });

        // Print functionality
        window.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 'p') {
                e.preventDefault();
                window.print();
            }
        });

        // Auto-refresh for pending status
        @if ($pengaduan->status == 'Proses')
            setInterval(() => {
                fetch(window.location.href, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newStatus = doc.querySelector('.badge')?.textContent.trim();
                        const currentStatus = document.querySelector('.badge')?.textContent.trim();

                        if (newStatus !== currentStatus) {
                            window.location.reload();
                        }
                    })
                    .catch(console.error);
            }, 30000);
        @endif
    </script>
</body>

</html>
