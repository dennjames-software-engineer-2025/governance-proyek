<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Akta Perkawinan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4CAF50;
            --secondary-color: #4CAF50;
            --accent-color: #;
            --success-color: #2acf78;
            --light-bg: rgba(255, 255, 255, 0.95);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-image: url('https://img.freepik.com/free-vector/abstract-geometric-wireframe-background_52683-59421.jpg');
            background-size: cover;
            background-attachment: fixed;
            background-position: center;
            position: relative;
            color: #333;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.6);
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
            color: #666;
            font-size: 1.1rem;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
            background-color: var(--light-bg);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-color), #5a8afa);
            color: white;
            text-align: center;
            padding: 1.5rem;
            font-weight: 600;
            font-size: 1.2rem;
            border-bottom: none;
        }

        .card-header-note {
            background: linear-gradient(135deg, var(--secondary-color), #83d8e6);
            color: white;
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
            color: #444;
            margin-bottom: 0.75rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            border: 1px solid #e2e8f0;
            background-color: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(55, 99, 244, 0.15);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #5a8afa);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 2.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(55, 99, 244, 0.25);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #2952d8, #4a7af7);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(55, 99, 244, 0.35);
        }

        .btn-success {
            background: linear-gradient(135deg, var(--success-color), #5adea0);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #20b866, #4ad896);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #818cf8, #a5b4fc);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #6b78f1, #97a8fc);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #f87171, #fca5a5);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #ef4444, #f87171);
            transform: translateY(-2px);
        }

        .upload-section {
            border: 2px dashed #cbd5e1;
            padding: 2rem;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.7);
            border-radius: 15px;
            transition: all 0.3s ease;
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
            transition: all 0.3s ease;
        }

        .signature-container:hover,
        #selfieContainer:hover {
            background-color: rgba(255, 255, 255, 0.9);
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
            border-bottom: 1px solid #e2e8f0;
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
            margin-bottom: 0.5rem;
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
            background-color: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
        }

        .progress-bar {
            background: linear-gradient(135deg, var(--primary-color), #5a8afa);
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

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .main-header {
                padding: 2rem 0;
            }

            .main-header h1 {
                font-size: 2rem;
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

        {{-- Header Akta Perkawinan --}}
        <div class="main-header">
            <h1>Layanan Akta Perkawinan</h1>
            <p>Silakan isi formulir permohonan dengan lengkap dan benar</p>
        </div>
        {{-- End Header Akta Perkawinan --}}

        {{-- Method Store Akta Perkawinan --}}
        <form action="{{ route('aktaperkawinan.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            {{-- Data Pemohon --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-user me-2"></i>Data Pemohon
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
                                <i class="fas fa-home me-2"></i>Jenis Kelamin
                            </label>
                            <select class="form-control" id="jenis_kelamin_pemohon" name="jenis_kelamin_pemohon"
                                disabled>
                                <option value="">Jenis Kelamin</option>
                                <option value="{{ $jenis_kelamin }}" {{ $jenis_kelamin ? 'selected' : '' }}>
                                    {{ $jenis_kelamin }}</option>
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

                        {{-- Unggah Foto KTP Pemohon --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-image fa-3x text-primary mb-3"></i>
                                    <h5>Unggah KTP Pemohon</h5>
                                    <p class="text-muted">Format file: JPG, JPEG, PNG (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('ktp_pemohon') is-invalid @enderror"
                                    id="unggahKTPPemohon" name="ktp_pemohon" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, 'KTPPemohon')">
                                @error('ktp_pemohon')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewKTPPemohon" class="mt-4 text-center d-none">
                                <div class="card">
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

                        {{-- Tanda Tangan --}}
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
            {{-- End Data Pemohon --}}

            {{-- Catatan --}}
            <div class="card">
                <div class="card-header-note">
                    <i class="fas fa-info-circle me-2"></i>Catatan Penting
                </div>
                <div class="card-body">
                    <ul>
                        <li>Isilah semua data sesuai permohonan akta kelahiran dengan benar dan teliti.</li>
                        <li>Kosongkan kolom yang tidak relevan dengan permohonan Anda.</li>
                        <li>Pastikan tanda tangan digital dan foto selfie terlihat jelas.</li>
                        <li>Dokumen yang diunggah harus dalam format PDF dengan ukuran maksimal 5 MB.</li>
                    </ul>
                </div>
            </div>
            {{-- End Catatan --}}

            <div class="section-divider">
                <span>DATA AKTA PERKAWINAN</span>
            </div>

            <!-- Data Akta Perkawinan Section -->
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-baby me-2"></i>Data Akta Perkawinan
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- nama_suami --}}
                        <div class="col-md-6">
                            <label for="nama_suami" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Suami
                            </label>
                            <input type="text" class="form-control @error('nama_suami') is-invalid @enderror"
                                name="nama_suami" id="nama_suami" placeholder="Masukkan Nama Lengkap Suami">
                            @error('nama_suami')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End nama_suami --}}

                        {{-- no_ktp_suami --}}
                        <div class="col-md-6">
                            <label for="no_ktp_suami" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>No Kartu Tanda Penduduk Suami
                            </label>
                            <input type="number" class="form-control @error('no_ktp_suami') is-invalid @enderror"
                                name="no_ktp_suami" id="no_ktp_suami"
                                placeholder="Masukkan Nomor Kartu Tanda Penduduk Suami">
                            @error('no_ktp_suami')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End no_ktp_suami --}}

                        {{-- no_kk_suami --}}
                        <div class="col-md-6">
                            <label for="no_kk_suami" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>No Kartu Keluarga Suami
                            </label>
                            <input type="number" class="form-control @error('no_kk_suami') is-invalid @enderror"
                                name="no_kk_suami" id="no_kk_suami"
                                placeholder="Masukkan Nomor Kartu Keluarga Suami">
                            @error('no_kk_suami')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- no_kk_suami --}}

                        {{-- nama_istri --}}
                        <div class="col-md-6">
                            <label for="nama_istri" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Istri
                            </label>
                            <input type="text" class="form-control @error('nama_istri') is-invalid @enderror"
                                name="nama_istri" id="nama_istri" placeholder="Masukkan Nama Lengkap Istri">
                            @error('nama_istri')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End nama_istri --}}

                        {{-- no_ktp_istri --}}
                        <div class="col-md-6">
                            <label for="no_ktp_istri" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>No Kartu Tanda Penduduk Istri
                            </label>
                            <input type="number" class="form-control @error('no_ktp_istri') is-invalid @enderror"
                                name="no_ktp_istri" id="no_ktp_istri"
                                placeholder="Masukkan Nomor Kartu Tanda Penduduk Istri">
                            @error('no_ktp_istri')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End no_ktp_suami --}}

                        {{-- no_kk_istri --}}
                        <div class="col-md-6">
                            <label for="no_kk_istri" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>No Kartu Keluarga Istri
                            </label>
                            <input type="number" class="form-control @error('no_kk_istri') is-invalid @enderror"
                                name="no_kk_istri" id="no_kk_istri"
                                placeholder="Masukkan Nomor Kartu Keluarga Istri">
                            @error('no_kk_istri')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End no_kk_istri --}}

                        {{-- tempat_menikah --}}
                        <div class="col-md-6">
                            <label for="tempat_menikah" class="form-label">
                                <i class="fas fa-male me-2"></i>Tempat Pernikahan
                            </label>
                            <input type="text" class="form-control @error('tempat_menikah') is-invalid @enderror"
                                name="tempat_menikah" id="tempat_menikah"
                                placeholder="Masukkan Tempat Pernikahan Anda">
                            @error('tempat_menikah')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End tempat_menikah --}}

                        {{-- tanggal_menikah --}}
                        <div class="col-md-6">
                            <label for="tanggal_menikah" class="form-label">
                                <i class="fas fa-calendar-alt me-2"></i>Tanggal Pernikahan Hubungan
                            </label>
                            <input type="date" class="form-control @error('tanggal_menikah') is-invalid @enderror"
                                name="tanggal_menikah" id="tanggal_menikah">
                            @error('tanggal_menikah')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End tanggal_perceraian --}}

                        {{-- KK Suami Istri --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Pernikahan</h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file"
                                    class="form-control @error('dokumen_pernikahan') is-invalid @enderror"
                                    id="unggahDokumenPernikahan" name="dokumen_pernikahan" accept=".pdf"
                                    onchange="previewPDF(this, 'previewDokumenPernikahan', 'pdfPreviewPernikahan', 'fileNameDokumenPernikahan')">
                                @error('dokumen_pernikahan')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewDokumenPernikahan" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreviewPernikahan" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF('unggahDokumenPernikahan', 'previewDokumenPernikahan', 'pdfPreviewPernikahan', 'fileNameDokumenPernikahan')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenPernikahan" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End KK Suami Istri --}}

                        {{-- KK Suami Istri --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Kartu Keluarga Suami Istri</h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file"
                                    class="form-control @error('kk_suami_istri') is-invalid @enderror"
                                    id="unggahDokumenKKSI" name="kk_suami_istri" accept=".pdf"
                                    onchange="previewPDF(this, 'previewDokumenKKSI', 'pdfPreviewKKSI', 'fileNameDokumenKKSI')">
                                @error('kk_suami_istri')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewDokumenKKSI" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreviewKKSI" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF('unggahDokumenKKSI', 'previewDokumenKKSI', 'pdfPreviewKKSI', 'fileNameDokumenKKSI')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenKKSI" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End KK Suami Istri --}}

                        {{-- Unggah Foto KTP Suami --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-image fa-3x text-primary mb-3"></i>
                                    <h5>Unggah KTP Suami</h5>
                                    <p class="text-muted">Format file: JPG, JPEG, PNG (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('ktp_suami') is-invalid @enderror"
                                    id="unggahKTPSuami" name="ktp_suami" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, 'KTPSuami')">
                                @error('ktp_suami')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewKTPSuami" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <img id="imagePreviewKTPSuami" class="img-fluid"
                                            style="max-height: 500px;" />
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadImage('KTPSuami')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameKTPSuami" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Unggah Foto KTP Suami --}}

                        {{-- Unggah Foto KTP Istri --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-image fa-3x text-primary mb-3"></i>
                                    <h5>Unggah KTP Istri</h5>
                                    <p class="text-muted">Format file: JPG, JPEG, PNG (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('ktp_istri') is-invalid @enderror"
                                    id="unggahKTPIstri" name="ktp_istri" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, 'KTPIstri')">
                                @error('ktp_istri')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewKTPIstri" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <img id="imagePreviewKTPIstri" class="img-fluid"
                                            style="max-height: 500px;" />
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadImage('KTPIstri')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameKTPIstri" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Unggah Foto KTP Istri --}}

                    </div>
                </div>
            </div>
            {{-- End Akta Perkawinan --}}

            <div class="section-divider">
                <span>DATA SAKSI</span>
            </div>

            {{-- Data Saksi --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-user-friends me-2"></i>Data Saksi
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Nama Lengkap Saksi --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_saksi" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Saksi
                            </label>
                            <input type="text"
                                class="form-control @error('nama_lengkap_saksi') is-invalid @enderror"
                                name="nama_lengkap_saksi" id="nama_saksi" placeholder="Nama Lengkap Saksi">
                            @error('nama_lengkap_saksi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nama Lengkap Saksi --}}

                        {{-- NIK Saksi --}}
                        <div class="col-md-6">
                            <label for="nik_saksi" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Saksi
                            </label>
                            <input type="number" class="form-control @error('no_nik_saksi') is-invalid @enderror"
                                name="no_nik_saksi" id="nik_saksi" placeholder="NIK Saksi">
                            @error('no_nik_saksi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End NIK Saksi --}}

                        {{-- Kewarganegaraan Saksi --}}
                        <div class="col-md-6">
                            <label for="kewarganegaraan_saksi" class="form-label">
                                <i class="fas fa-flag me-2"></i>Kewarganegaraan Saksi
                            </label>
                            <input type="text"
                                class="form-control @error('kewarganegaraan_saksi') is-invalid @enderror"
                                name="kewarganegaraan_saksi" id="kewarganegaraan_saksi"
                                placeholder="Kewarganegaraan Saksi">
                            @error('kewarganegaraan_saksi')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Kewarganegaraan Saksi --}}

                        {{-- Unggah Foto KTP Saksi --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-image fa-3x text-primary mb-3"></i>
                                    <h5>Unggah KTP Saksi</h5>
                                    <p class="text-muted">Format file: JPG, JPEG, PNG (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('ktp_saksi') is-invalid @enderror"
                                    id="unggahKTPSaksi" name="ktp_saksi" accept=".jpg,.jpeg,.png"
                                    onchange="previewImage(this, 'KTPSaksi')">
                                @error('ktp_saksi')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewKTPSaksi" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <img id="imagePreviewKTPSaksi" class="img-fluid"
                                            style="max-height: 500px;" />
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadImage('KTPSaksi')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameKTPSaksi" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Unggah Foto KTP Saksi --}}

                    </div>
                </div>
            </div>
            {{-- End Data Saksi --}}

            {{-- Data Validasi --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-user-friends me-2"></i>Data Validasi
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Hubungan Pemohon --}}
                        <div class="col-md-12">
                            <label for="hubungan_pemohon" class="form-label">
                                <i class="fas fa-user me-2"></i>Hubungan Pemohon
                            </label>
                            <textarea class="form-control @error('hubungan_pemohon') is-invalid @enderror" name="hubungan_pemohon"
                                id="hubungan_pemohon" rows="4" placeholder="Jelaskan hubungan pemohon dengan yang diajukan..."></textarea>
                            <small class="text-muted">Jelaskan secara detail hubungan pemohon dengan orang yang
                                dibuatkan dokumen (contoh: Anak kandung, Saudara kandung, dsb)</small>
                            @error('hubungan_pemohon')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Hubungan Pemohon --}}

                        {{-- Unggah Dokumen KK Hubungan --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Kartu Keluarga </h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('kk_hubungan') is-invalid @enderror"
                                    id="unggahDokumenKKHubungan" name="kk_hubungan" accept=".pdf"
                                    onchange="previewPDF(this, 'previewDokumenKKHubungan', 'pdfPreviewKKHubungan', 'fileNameDokumenKKHubungan')">
                                @error('kk_hubungan')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div id="previewDokumenKKHubungan" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreviewKKHubungan" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF('unggahDokumenKKHubungan', 'previewDokumenKKHubungan', 'pdfPreviewKKHubungan', 'fileNameDokumenKKHubungan')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenKKHubungan" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Unggah Dokumen KK Hubungan --}}

                    </div>
                </div>
            </div>
            {{-- End Data Validasi --}}

            <div class="d-flex justify-content-center my-5">
                <button type="button" class="btn btn-secondary mx-2"
                    onclick="window.location.href='{{ route('aktaperkawinan.syarat') }}'"><i
                        class="fas fa-arrow-left me-2"></i>Kembali</button>
                <button type="submit" class="btn btn-primary mx-2"><i class="fas fa-paper-plane me-2"></i>Kirim
                    Permohonan</button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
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

    {{-- Preview PDF --}}
    <script>
        function previewPDF(input, previewContainerId, pdfPreviewId, fileNameSpanId) {
            const previewContainer = document.getElementById(previewContainerId);
            const pdfPreview = document.getElementById(pdfPreviewId);
            const fileNameSpan = document.getElementById(fileNameSpanId);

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
        function cancelUploadPDF(inputId, previewContainerId, pdfPreviewId, fileNameSpanId) {
            // Reset input file
            const fileInput = document.getElementById(inputId);
            fileInput.value = '';

            // Sembunyikan container preview
            const previewContainer = document.getElementById(previewContainerId);
            previewContainer.classList.add('d-none');

            // Kosongkan area preview
            const pdfPreview = document.getElementById(pdfPreviewId);
            pdfPreview.innerHTML = '';

            // Reset span nama file
            const fileNameSpan = document.getElementById(fileNameSpanId);
            fileNameSpan.textContent = '';
        }
    </script>
    {{-- End Preview PDF --}}

    {{-- Preview Foto KTP --}}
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
    {{-- End Preview Foto KTP --}}

    {{-- API Wilayah Indonesia --}}
    <script>
        $(document).ready(function() {
            // Ambil data provinsi
            $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json", function(data) {
                $.each(data, function(i, item) {
                    $('#provinsi').append($('<option>', {
                        value: item.id,
                        text: item.name
                    }));
                });
            });

            // Saat provinsi berubah
            $('#provinsi').on('change', function() {
                var provId = $(this).val();
                $('#kabupaten').empty().append('<option>-- Pilih Kabupaten --</option>');
                $('#kecamatan').empty().append('<option>-- Pilih Kecamatan --</option>');
                $('#desa').empty().append('<option>-- Pilih Desa --</option>');

                if (provId) {
                    $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/" + provId +
                        ".json",
                        function(data) {
                            $.each(data, function(i, item) {
                                $('#kabupaten').append($('<option>', {
                                    value: item.id,
                                    text: item.name
                                }));
                            });
                        });
                }
            });

            // Saat kabupaten berubah
            $('#kabupaten').on('change', function() {
                var kabId = $(this).val();
                $('#kecamatan').empty().append('<option>-- Pilih Kecamatan --</option>');
                $('#desa').empty().append('<option>-- Pilih Desa --</option>');

                if (kabId) {
                    $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/districts/" + kabId +
                        ".json",
                        function(data) {
                            $.each(data, function(i, item) {
                                $('#kecamatan').append($('<option>', {
                                    value: item.id,
                                    text: item.name
                                }));
                            });
                        });
                }
            });

            // Saat kecamatan berubah
            $('#kecamatan').on('change', function() {
                var kecId = $(this).val();
                $('#desa').empty().append('<option>-- Pilih Desa --</option>');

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

</html>
