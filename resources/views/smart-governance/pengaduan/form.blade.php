<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaduan Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
            font-family: 'Poppins', sans-serif;
            background-image: url('https://img.freepik.com/free-vector/abstract-geometric-wireframe-background_52683-59421.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            position: relative;
            color: var(--dark-color);
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.7);
            z-index: -1;
        }

        .container {
            max-width: 1000px;
            padding-bottom: 50px;
        }

        .main-header {
            padding: 3rem 0;
            text-align: center;
            margin-bottom: 2rem;
            position: relative;
        }

        .main-header h1 {
            font-weight: 700;
            color: var(--primary-color);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.1);
        }

        .main-header p {
            color: var(--dark-color);
            font-size: 1.1rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.95);
            transition: var(--transition);
            border-left: 5px solid var(--primary-color);
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            text-align: center;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.2rem;
            border-bottom: none;
        }

        .card-header-note {
            background: linear-gradient(135deg, var(--accent-color), #f0ad4e);
            color: var(--dark-color);
            text-align: center;
            padding: 1.2rem;
            font-weight: 600;
            border-bottom: none;
        }

        .card-header {
            background-color: rgba(255, 255, 255, 0.7);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.2rem;
        }

        .card-body {
            padding: 2rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--dark-color);
            margin-bottom: 0.75rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background-color: rgba(255, 255, 255, 0.9);
            transition: var(--transition);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(26, 135, 84, 0.25);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2.5rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(26, 135, 84, 0.25);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(26, 135, 84, 0.35);
        }

        .btn-success {
            background: var(--primary-color);
            border: none;
            transition: var(--transition);
        }

        .btn-success:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: #6c757d;
            border: none;
            transition: var(--transition);
        }


        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        .btn-danger {
            background: #dc3545;
            border: none;
            transition: var(--transition);
        }

        .btn-danger:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .upload-section {
            border: 2px dashed var(--primary-light);
            padding: 2rem;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            transition: var(--transition);
        }

        .upload-section:hover {
            border-color: var(--primary-color);
            background-color: rgba(255, 255, 255, 0.9);
        }

        /* Signature and Selfie Components Styling */
        .signature-container,
        #selfieContainer {
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            padding: 1.5rem;
            transition: var(--transition);
            border: 1px solid var(--primary-light);
        }

        .signature-container:hover,
        #selfieContainer:hover {
            background-color: rgba(255, 255, 255, 0.9);
            border-color: var(--primary-color);
        }

        #signatureCanvas {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            cursor: crosshair;
            background-color: #fff;
            touch-action: none;
            width: 100%;
            max-width: 400px;
            display: block;
            margin: 0 auto;
        }

        #selfieCanvas {
            max-width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            margin-top: 10px;
        }

        video {
            max-width: 100%;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
        }

        /* Section dividers */
        .section-divider {
            display: flex;
            align-items: center;
            margin: 2rem 0;
        }

        .section-divider span {
            padding: 0 15px;
            font-weight: 600;
            color: var(--primary-color);
        }

        .section-divider:before,
        .section-divider:after {
            content: "";
            flex: 1;
            border-bottom: 1px solid var(--primary-light);
        }

        /* Form section indicators */
        .form-section-indicator {
            position: absolute;
            left: -15px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .card ul li {
            position: relative;
            padding-left: 1.5rem;
            margin-bottom: 0.75rem;
            list-style-type: none;
        }

        .card ul li:before {
            content: "\f00c";
            font-family: "Font Awesome 6 Free";
            font-weight: 900;
            position: absolute;
            left: 0;
            color: var(--primary-color);
        }

        /* Progress bar */
        .progress-container {
            margin-bottom: 2rem;
        }

        .progress {
            height: 8px;
            background-color: var(--primary-light);
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            width: 33.3%;
        }

        .progress-labels {
            display: flex;
            justify-content: space-between;
            margin-top: 0.5rem;
        }

        .progress-label {
            font-size: 0.875rem;
            color: #64748b;
        }

        .progress-label.active {
            color: var(--primary-color);
            font-weight: 600;
        }

        /* Alert styles */
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: var(--shadow);
        }

        .alert-success {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            border-left: 4px solid var(--primary-color);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border-left: 4px solid #dc3545;
        }

        /* File upload preview styling */
        .preview-card {
            border-radius: 10px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        /* Icon enhancements */
        .fa-3x {
            color: var(--primary-color);
        }

        /* Button groups */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin: 2rem 0;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-header {
                padding: 2rem 0;
            }

            .main-header h1 {
                font-size: 2rem;
            }

            .button-group {
                flex-direction: column;
                gap: 0.5rem;
            }

            .card-body {
                padding: 1.5rem;
            }

            #signatureCanvas,
            #selfieCanvas {
                width: 100% !important;
                height: auto !important;
            }
        }
    </style>
</head>

<body>
    {{-- Message Success --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    {{-- End --}}

    {{-- Message Error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{!! session('error') !!}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    {{-- End --}}

    <div class="container mt-5">

        {{-- Header Pengaduan Desa --}}
        <div class="main-header">
            <h1><i class="fas fa-file-contract me-2"></i>Layanan Pengaduan Desa</h1>
            <p>Silakan isi formulir permohonan dengan lengkap dan benar</p>
        </div>
        {{-- End Header Pengaduan Desa  --}}

        {{-- Method Store Pengaduan Desa --}}
        <form action="{{ route('pengaduandesa.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Data Pemohon --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-user me-2"></i>DATA PEMOHON
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Nama Lengkap Pemohon --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_pemohon" class="form-label">
                                <i class="fas fa-id-card me-2"></i>Nama Lengkap Pemohon
                            </label>
                            <input type="text" class="form-control" name="nama_lengkap_pemohon"
                                id="nama_lengkap_pemohon" placeholder="Masukkan nama lengkap Anda" required
                                value="{{ $nama_lengkap }}" readonly>
                        </div>
                        {{-- End Nama Lengkap Pemohon --}}

                        {{-- Jenis Kelamin Pemohon --}}
                        <div class="col-md-6">
                            <label for="jenis_kelamin_pemohon" class="form-label">
                                <i class="fas fa-venus-mars me-2"></i>Jenis Kelamin Pemohon
                            </label>
                            <select name="jenis_kelamin_pemohon" id="jenis_kelamin_pemohon" class="form-select" disabled>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki" {{ $jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                                    Laki-laki</option>
                                <option value="Perempuan" {{ $jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                                    Perempuan</option>
                            </select>
                            <input type="hidden" name="jenis_kelamin_pemohon" value="{{ $jenis_kelamin }}">
                        </div>
                        {{-- End Jenis Kelamin Pemohon --}}

                        {{-- No KK --}}
                        <div class="col-md-6">
                            <label for="no_kk_pemohon" class="form-label">
                                <i class="fas fa-address-card me-2"></i>No. Kartu Keluarga
                            </label>
                            <input type="number" class="form-control" name="no_kk_pemohon" id="no_kk_pemohon"
                                placeholder="Masukkan No. Kartu Keluarga" required value="{{ $no_kk }}" readonly>
                        </div>
                        {{-- End No KK --}}

                        {{-- NIK Pemohon --}}
                        <div class="col-md-6">
                            <label for="nik_pemohon" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Pemohon
                            </label>
                            <input type="number" class="form-control" name="nik_pemohon" id="nik_pemohon"
                                placeholder="Nomor Induk Kependudukan" required value="{{ $nik }}" readonly>
                        </div>
                        {{-- End NIK Pemohon --}}

                        {{-- No Tel Pemohon --}}
                        <div class="col-md-6">
                            <label for="no_telepon_pemohon" class="form-label">
                                <i class="fas fa-phone me-2"></i>No. Telepon Pemohon
                            </label>
                            <input type="number" class="form-control" name="no_telepon_pemohon" id="no_telepon_pemohon"
                                placeholder="No. Telepon" required value="{{ $nomor_telepon }}" readonly>
                        </div>
                        {{-- End No Tel Pemohon --}}

                        {{-- Kewarganegaraan Pemohon --}}
                        <div class="col-md-6">
                            <label for="kewarganegaraan_pemohon" class="form-label">
                                <i class="fas fa-flag me-2"></i>Kewarganegaraan Pemohon
                            </label>
                            <input type="text" class="form-control" name="kewarganegaraan_pemohon"
                                id="kewarganegaraan_pemohon" placeholder="Masukkan Kewarganegaraan Anda"
                                value="{{ $kewarganegaraan ?? 'Indonesia' }}" readonly>
                        </div>
                        {{-- End Kewarganegaraan Pemohon --}}

                        {{-- Provinsi --}}
                        <div class="col-md-6">
                            <label for="provinsi" class="form-label">
                                <i class="fas fa-home me-2"></i>Provinsi
                            </label>
                            <select class="form-control" id="provinsi" name="provinsi" disabled>
                                <option value="">-- Pilih Provinsi --</option>
                                {{-- Opsi provinsi akan diisi via JavaScript atau dari database --}}
                                <option value="{{ $provinsi }}" {{ $provinsi ? 'selected' : '' }}>
                                    {{ $provinsi }}</option>
                            </select>
                            <input type="hidden" name="provinsi" value="{{ $provinsi }}">
                        </div>
                        {{-- End Provinsi --}}

                        {{-- Kabupaten / Kota --}}
                        <div class="col-md-6">
                            <label for="kabupaten" class="form-label">
                                <i class="fas fa-home me-2"></i>Kabupaten / Kota
                            </label>
                            <select class="form-control" id="kabupaten" name="kabupaten" disabled>
                                <option value="">-- Pilih Kabupaten --</option>
                                <option value="{{ $kabupaten }}" {{ $kabupaten ? 'selected' : '' }}>
                                    {{ $kabupaten }}</option>
                            </select>
                            <input type="hidden" name="kabupaten" value="{{ $kabupaten }}">
                        </div>
                        {{-- End Kabupaten / Kota --}}

                        {{-- Kecamatan --}}
                        <div class="col-md-6">
                            <label for="kecamatan" class="form-label">
                                <i class="fas fa-home me-2"></i>Kecamatan
                            </label>
                            <select class="form-control" id="kecamatan" name="kecamatan" disabled>
                                <option value="">-- Pilih Kecamatan --</option>
                                <option value="{{ $kecamatan }}" {{ $kecamatan ? 'selected' : '' }}>
                                    {{ $kecamatan }}</option>
                            </select>
                            <input type="hidden" name="kecamatan" value="{{ $kecamatan }}">
                        </div>
                        {{-- End Kecamatan --}}

                        {{-- Asal Desa Pemohon --}}
                        <div class="col-md-6">
                            <label for="desa" class="form-label">
                                <i class="fas fa-home me-2"></i>Asal Desa Pemohon
                            </label>
                            <select class="form-control" id="desa" name="asal_desa_pemohon" disabled>
                                <option value="">-- Pilih Desa --</option>
                                <option value="{{ $asal_desa_pemohon }}" {{ $asal_desa_pemohon ? 'selected' : '' }}>
                                    {{ $asal_desa_pemohon }}</option>
                            </select>
                            <input type="hidden" name="asal_desa_pemohon" value="{{ $asal_desa_pemohon }}">
                        </div>
                        {{-- End Asal Desa Pemohon --}}
                    </div>
                </div>
            </div>
            {{-- End Data Pemohon --}}

            {{-- Dokumen Identitas --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-id-card me-2"></i>DOKUMEN IDENTITAS
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Unggah Foto KTP Pemohon --}}
                        <div class="col-md-12">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-id-card fa-3x mb-3"></i>
                                    <h5>Unggah KTP Pemohon</h5>
                                    <p class="text-muted">Format file: JPG, JPEG, PNG (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('ktp_pemohon') is-invalid @enderror" id="unggahKTPPemohon" name="ktp_pemohon"
                                    accept=".jpg,.jpeg,.png" onchange="previewImage(this, 'KTPPemohon')">
                                    @error('ktp_pemohon')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                            <div id="previewKTPPemohon" class="mt-4 text-center d-none">
                                <div class="card preview-card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <img id="imagePreviewKTPPemohon" class="img-fluid"
                                            style="max-height: 500px;" />
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadImage('KTPPemohon')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameKTPPemohon" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Unggah Foto KTP Pemohon --}}

                        {{-- Tanda Tangan & Foto Selfie Container --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="tanda_tangan_digital" class="form-label">
                                    <i class="fas fa-signature me-2"></i>Tanda Tangan Digital
                                </label>
                                <div class="signature-container border rounded p-3">
                                    <canvas id="signatureCanvas" width="400" height="200"
                                        class="border rounded w-100"></canvas>
                                    <div class="mt-3 text-center">
                                        <button type="button" id="clearSignature" class="btn btn-secondary"><i
                                                class="fas fa-eraser me-2"></i>Clear</button>
                                    </div>
                                    <input type="hidden" name="tanda_tangan_digital" id="tanda_tangan_digital">
                                </div>
                            </div>
                        </div>
                        {{-- End Tanda Tangan --}}

                        {{-- Foto Selfie --}}
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="foto_selfie" class="form-label">
                                    <i class="fas fa-camera me-2"></i>Foto Selfie Pemohon
                                </label>
                                <div id="selfieContainer" class="border rounded p-3 text-center">
                                    <button type="button" id="startCamera" class="btn btn-primary">
                                        <i class="fas fa-video me-2"></i>Buka Kamera
                                    </button>
                                    <button type="button" id="captureBtn" class="btn btn-success mb-2"
                                        style="display: none;"><i class="fas fa-camera me-2"></i>Ambil Foto</button>
                                    <button type="button" id="retakeBtn" class="btn btn-secondary mb-2"
                                        style="display: none;"><i class="fas fa-redo me-2"></i>Ambil Ulang</button>
                                    <canvas id="selfieCanvas" style="display: none; max-width: 100%;"
                                        class="border rounded"></canvas>
                                    <input type="hidden" name="foto_selfie" id="foto_selfie">
                                </div>
                            </div>
                        </div>
                        {{-- End Foto Selfie --}}

                    </div>
                </div>
            </div>
            {{-- End Dokumen Identitas --}}

            <div class="section-divider">
                <span>DATA PENGADUAN DESA</span>
            </div>

            {{-- Data Pengaduan Desa --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-file-alt me-2"></i>DATA PENGADUAN DESA
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Judul Pengaduan --}}
                        <div class="col-md-6">
                            <label for="judul_pengaduan" class="form-label">
                                <i class="fas fa-user me-2"></i>Judul Pengaduan
                            </label>
                            <input type="text" class="form-control @error('judul_pengaduan') is-invalid @enderror" name="judul_pengaduan" id="judul_pengaduan"
                                placeholder="Judul Pengaduan Anda">
                                @error('judul_pengaduan')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Judul Pengaduan --}}

                        {{-- Isi Pengaduan --}}
                        <div class="col-md-6">
                            <label for="isi_pengaduan" class="form-label">
                                <i class="fas fa-user me-2"></i>Isi Pengaduan
                            </label>
                            <input type="text" class="form-control @error('isi_pengaduan') is-invalid @enderror" name="isi_pengaduan" id="isi_pengaduan"
                                placeholder="Isi Pengaduan Anda">
                                @error('isi_pengaduan')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Isi Pengaduan --}}

                        {{-- Foto Pengaduan --}}
                        <div class="col-md-12">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-id-card fa-3x mb-3"></i>
                                    <h5>Unggah Foto Pengaduan (Jika Ada)</h5>
                                    <p class="text-muted">Format file: JPG, JPEG, PNG (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control" id="unggahFotoPengaduan"
                                    name="foto_pengaduan" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, 'FotoPengaduan')">
                            </div>
                            <div id="previewFotoPengaduan" class="mt-4 text-center d-none">
                                <div class="card preview-card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <img id="imagePreviewFotoPengaduan" class="img-fluid"
                                            style="max-height: 500px;" />
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadImage('FotoPengaduan')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameFotoPengaduan" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Foto Pengaduan  --}}

                        {{-- Dokumen Pengaduan --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Pengaduan</h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control" id="unggahDokumenPengaduan"
                                    name="dokumen_pengaduan" accept=".pdf" onchange="previewPDF(this)">
                            </div>
                            <div id="previewDokumenPengaduan" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreview" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF()"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenPengaduan" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Dokumen Pengaduan --}}

                    </div>
                </div>
            </div>
            {{-- End --}}

            {{-- Catatan --}}
            <div class="card">
                <div class="card-header-note">
                    <i class="fas fa-info-circle me-2"></i>CATATAN PENTING
                </div>
                <div class="card-body">
                    <ul>
                        <li>Isilah semua data sesuai permohonan legalisir dokumen dengan benar dan teliti.</li>
                        <li>Kosongkan kolom yang tidak relevan dengan permohonan Anda.</li>
                        <li>Pastikan tanda tangan digital dan foto selfie terlihat jelas.</li>
                        <li>Dokumen yang diunggah harus dalam format yang ditentukan dengan ukuran maksimal 5 MB.</li>
                        <li>Periksa kembali semua data sebelum mengirimkan permohonan.</li>
                    </ul>
                </div>
            </div>
            {{-- End Catatan --}}

            <div class="button-group mt-5">
                <button type="button" class="btn btn-secondary"
                    onclick="window.location.href='{{ route('pengaduandesa.syarat') }}'">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane me-2"></i>Kirim Permohonan
                </button>
            </div>
        </form>
        {{-- End Method Store Pengaduan Desa --}}

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // Digital Signature Functionality
        let signaturePad;

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize signature pad
            const canvas = document.getElementById('signatureCanvas');
            if (canvas) {
                signaturePad = new SignaturePad(canvas, {
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    penColor: 'black'
                });

                // Add clear button functionality
                document.getElementById('clearSignature').addEventListener('click', function() {
                    signaturePad.clear();
                });

                // When form is submitted, convert signature to base64
                document.querySelector('form').addEventListener('submit', function(e) {
                    if (signaturePad.isEmpty()) {
                        e.preventDefault();
                        alert('Harap lengkapi tanda tangan digital Anda!');
                        return false;
                    }

                    // Convert signature to base64 string and store in hidden input
                    let signatureData = signaturePad.toDataURL();
                    document.getElementById('tanda_tangan_digital').value = signatureData;
                });
            }

            // Initialize webcam functionality
            const selfieContainer = document.getElementById('selfieContainer');
            const selfieCanvas = document.getElementById('selfieCanvas');
            const captureBtn = document.getElementById('captureBtn');
            const retakeBtn = document.getElementById('retakeBtn');
            const selfieInput = document.getElementById('foto_selfie');
            let stream;
            let video;

            // Setup webcam
            if (selfieContainer) {
                video = document.createElement('video');
                video.setAttribute('autoplay', '');
                video.setAttribute('playsinline', '');

                // Start webcam stream
                document.getElementById('startCamera').addEventListener('click', async function() {
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: "user"
                            },
                            audio: false
                        });
                        video.srcObject = stream;
                        video.play();
                        selfieContainer.appendChild(video);

                        document.getElementById('startCamera').style.display = 'none';
                        captureBtn.style.display = 'block';
                        selfieCanvas.style.display = 'none';
                        retakeBtn.style.display = 'none';
                    } catch (err) {
                        alert('Error accessing camera: ' + err.message);
                        console.error('Error accessing camera:', err);
                    }
                });

                // Capture selfie
                captureBtn.addEventListener('click', function() {
                    selfieCanvas.width = video.videoWidth;
                    selfieCanvas.height = video.videoHeight;
                    const context = selfieCanvas.getContext('2d');
                    context.drawImage(video, 0, 0, selfieCanvas.width, selfieCanvas.height);

                    // Convert to base64 and store in hidden input
                    const selfieData = selfieCanvas.toDataURL('image/png');
                    selfieInput.value = selfieData;

                    // Stop video stream and hide video element
                    video.style.display = 'none';
                    if (stream) {
                        stream.getTracks().forEach(track => track.stop());
                    }

                    // Show the captured image and retake button
                    selfieCanvas.style.display = 'block';
                    captureBtn.style.display = 'none';
                    retakeBtn.style.display = 'block';
                });

                // Retake selfie
                retakeBtn.addEventListener('click', async function() {
                    try {
                        stream = await navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: "user"
                            },
                            audio: false
                        });
                        video.srcObject = stream;
                        video.play();
                        video.style.display = 'block';

                        selfieCanvas.style.display = 'none';
                        captureBtn.style.display = 'block';
                        retakeBtn.style.display = 'none';
                    } catch (err) {
                        alert('Error accessing camera: ' + err.message);
                        console.error('Error accessing camera:', err);
                    }
                });
            }
        });
    </script>

    {{-- Preview Dokumen Pengaduan --}}
    <script>
        function previewPDF(input) {
            const previewContainer = document.getElementById('previewDokumenPengaduan');
            const pdfPreview = document.getElementById('pdfPreview');
            const fileNameSpan = document.getElementById('fileNameDokumenPengaduan');

            // Reset preview area
            pdfPreview.innerHTML = '';

            const file = input.files[0];
            if (file) {
                // Validasi tipe file
                if (file.type !== 'application/pdf') {
                    alert('Hanya file PDF yang diperbolehkan!');
                    input.value = '';
                    return;
                }

                // Validasi ukuran file (maksimal 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file maksimal 5MB!');
                    input.value = '';
                    return;
                }

                // Tampilkan nama file
                fileNameSpan.textContent = file.name;

                // Tampilkan container preview
                previewContainer.classList.remove('d-none');

                // Buat URL objek untuk file
                const fileUrl = URL.createObjectURL(file);

                // Gunakan iframe untuk menampilkan PDF
                const iframe = document.createElement('iframe');
                iframe.src = fileUrl;
                iframe.width = '100%';
                iframe.height = '500px';
                iframe.style.border = 'none';

                pdfPreview.appendChild(iframe);
            }
        }

        // Fungsi untuk membatalkan unggahan PDF
        function cancelUploadPDF() {
            // Reset input file
            const fileInput = document.getElementById('unggahDokumenPengaduan');
            fileInput.value = '';

            // Sembunyikan container preview
            const previewContainer = document.getElementById('previewDokumenPengaduan');
            previewContainer.classList.add('d-none');

            // Kosongkan area preview
            const pdfPreview = document.getElementById('pdfPreview');
            pdfPreview.innerHTML = '';

            // Reset span nama file
            const fileNameSpan = document.getElementById('fileNameDokumenPengaduan');
            fileNameSpan.textContent = '';
        }
    </script>
    {{-- End Preview Dokumen Pengaduan --}}

    {{-- Preview Foto Pengaduan --}}
    <script>
        function previewImage(input, type) {
            // Tentukan elemen berdasarkan tipe (KTPPemohon atau KTPSaksi)
            const previewContainer = document.getElementById(`preview${type}`);
            const imagePreview = document.getElementById(`imagePreview${type}`);
            const fileName = document.getElementById(`fileName${type}`);

            if (input.files && input.files[0]) {
                const file = input.files[0];

                // Validasi tipe file
                if (!['image/jpeg', 'image/jpg', 'image/png'].includes(file.type)) {
                    alert('Hanya file JPG, JPEG, atau PNG yang diperbolehkan!');
                    input.value = '';
                    return;
                }

                // Validasi ukuran file (maksimal 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file maksimal 5MB!');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    previewContainer.classList.remove('d-none');
                    fileName.textContent = file.name;
                };

                reader.readAsDataURL(file);
            }
        }

        function cancelUploadImage(type) {
            const inputId = `unggah${type}`;
            const previewId = `preview${type}`;

            // Reset input file
            const input = document.getElementById(inputId);
            input.value = '';

            // Sembunyikan container preview
            const previewContainer = document.getElementById(previewId);
            previewContainer.classList.add('d-none');

            // Reset nama file
            const fileName = document.getElementById(`fileName${type}`);
            if (fileName) {
                fileName.textContent = '';
            }
        }
    </script>
    {{-- End Preview Foto Pengaduan --}}

    {{-- API Wilayah Indonesia --}}
    <script>
        $(document).ready(function() {
            // Ambil data provinsi
            $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json", function(data) {
                $.each(data, function(i, item) {
                    $('#provinsi').append($('<option>', {
                        value: item
                            .name, // ✅ Yang dikirim ke backend tetap nama provinsi
                        text: item.name, // ✅ Yang ditampilkan di UI
                        'data-id': item.id // ✅ Simpan ID buat dipakai di cascading
                    }));
                });
            });

            // Saat provinsi berubah
            $('#provinsi').on('change', function() {
                var provId = $(this).find('option:selected').attr('data-id');

                $('#kabupaten').empty().append('<option value="">-- Pilih Kabupaten --</option>');
                $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');
                $('#desa').empty().append('<option value="">-- Pilih Desa --</option>');

                if (provId) {
                    $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/" + provId +
                        ".json",
                        function(data) {
                            $.each(data, function(i, item) {
                                $('#kabupaten').append($('<option>', {
                                    value: item.name,
                                    text: item.name,
                                    'data-id': item.id
                                }));
                            });
                        });
                }
            });

            // Saat kabupaten berubah
            $('#kabupaten').on('change', function() {
                var kabId = $(this).find('option:selected').attr('data-id');

                $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');
                $('#desa').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kabId) {
                    $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/districts/" + kabId +
                        ".json",
                        function(data) {
                            $.each(data, function(i, item) {
                                $('#kecamatan').append($('<option>', {
                                    value: item.name,
                                    text: item.name,
                                    'data-id': item.id
                                }));
                            });
                        });
                }
            });

            // Saat kecamatan berubah
            $('#kecamatan').on('change', function() {
                var kecId = $(this).find('option:selected').attr('data-id');

                $('#desa').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kecId) {
                    $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/villages/" + kecId +
                        ".json",
                        function(data) {
                            $.each(data, function(i, item) {
                                $('#desa').append($('<option>', {
                                    value: item.name,
                                    text: item.name
                                }));
                            });
                        });
                }
            });
        });
    </script>
    {{-- End API Wilayah Indonesia --}}
</body>
