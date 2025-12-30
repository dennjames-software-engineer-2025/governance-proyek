<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengangkatan Anak</title>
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

        {{-- Header Section --}}
        <div class="main-header">
            <h1>Layanan Data Pengangkatan Anak</h1>
            <p>Silakan isi formulir permohonan dengan lengkap dan benar</p>
        </div>

        <form action="{{ route('pengangkatananak.store') }}" method="POST" enctype="multipart/form-data">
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

            {{-- Section Data Calon Anak Angkat --}}
            <div class="section-divider">
                <span>DATA CALON ANAK ANGKAT</span>
            </div>

            {{-- Data Anak Angkat --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-baby me-2"></i>Data Calon Anak Angkat
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Nama Lengkap --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_anak" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Calon Anak Angkat
                            </label>
                            <input type="text" class="form-control @error('nama_lengkap_anak') is-invalid @enderror" name="nama_lengkap_anak" id="nama_lengkap_anak"
                                placeholder="Nama Lengkap Calon Anak Angkat">
                                @error('nama_lengkap_anak')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nama Lengkap --}}

                        {{-- NIK Anak --}}
                        <div class="col-md-6">
                            <label for="nik_anak" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Anak
                            </label>
                            <input type="number" class="form-control @error('nik_anak') is-invalid @enderror" name="nik_anak" id="nik_anak"
                                placeholder="NIK Anak">
                                @error('nik_anak')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End NIK Anak --}}

                        {{-- Jenis Kelamin --}}
                        <div class="col-md-6">
                            <label for="jenis_kelamin_anak" class="form-label">
                                <i class="fas fa-venus-mars me-2"></i>Jenis Kelamin Calon Anak Angkat
                            </label>
                            <select name="jenis_kelamin_anak" id="jenis_kelamin_anak" class="form-select @error('jenis_kelamin_anak') is-invalid @enderror" >
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="Laki-laki">Laki-laki</option>
                                <option value="Perempuan">Perempuan</option>
                            </select>
                            @error('jenis_kelamin_anak')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Jenis Kelamin --}}

                        {{-- Tempat Lahir --}}
                        <div class="col-md-6">
                            <label for="tempat_lahir_anak" class="form-label">
                                <i class="fas fa-hospital me-2"></i>Tempat Lahir Calon Anak Angkat
                            </label>
                            <input type="text" class="form-control @error('tempat_lahir_anak') is-invalid @enderror" name="tempat_lahir_anak" id="tempat_lahir_anak"
                                placeholder="Tempat Lahir Anak">
                                @error('tempat_lahir_anak')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tempat Lahir --}}

                        {{-- Tanggal Lahir --}}
                        <div class="col-md-6">
                            <label for="tanggal_lahir_anak" class="form-label">
                                <i class="fas fa-calendar-alt me-2"></i>Tanggal Lahir Calon Anak Angkat
                            </label>
                            <input type="date" class="form-control @error('tanggal_lahir_anak') is-invalid @enderror" name="tanggal_lahir_anak" id="tanggal_lahir_anak">
                            @error('tanggal_lahir_anak')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tanggal Lahir --}}

                        {{-- Nomor Akta Kelahiran --}}
                        <div class="col-md-6">
                            <label for="nomor_akta_kelahiran" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Nomor Akta Kelahiran 
                            </label>
                            <input type="number" class="form-control @error('nomor_akta_kelahiran') is-invalid @enderror" name="nomor_akta_kelahiran" id="nomor_akta_kelahiran"
                                placeholder="Nomor Akta Kelahiran">
                                @error('nomor_akta_kelahiran')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nomor Akta Kelahiran --}}

                        {{-- Tanggal Terbit --}}
                        <div class="col-md-6">
                            <label for="tanggal_terbit" class="form-label">
                                <i class="fas fa-address-card me-2"></i>Tanggal Terbit Akta Kelahiran
                            </label>
                            <input type="date" class="form-control @error('tanggal_terbit') is-invalid @enderror" name="tanggal_terbit" id="tanggal_terbit"
                                placeholder="Tanggal Terbit Akta Kelahiran">
                                @error('tanggal_terbit')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tanggal Terbit --}}

                        {{-- Kota Terbit --}}
                        <div class="col-md-6">
                            <label for="kota_terbit" class="form-label">
                                <i class="fas fa-flag me-2"></i>Kota Terbit Akta Kelahiran
                            </label>
                            <input type="text" class="form-control @error('kota_terbit') is-invalid @enderror" name="kota_terbit" id="kota_terbit"
                                placeholder="Kota Terbit Akta Kelahiran">
                                @error('kota_terbit')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Kota Terbit --}}

                        {{-- Dokumen Akta Kelahiran Anak Angkat --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Akta Kelahiran Anak Angkat</h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('akta_kelahiran_anak') is-invalid @enderror" id="unggahDokumenAKA"
                                    name="akta_kelahiran_anak" accept=".pdf"
                                    onchange="previewPDF(this, 'previewDokumenAKA', 'pdfPreviewAKA', 'fileNameDokumenAKA')">
                                    @error('akta_kelahiran_anak')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                            <div id="previewDokumenAKA" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreviewAKA" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF('unggahDokumenAKA', 'previewDokumenAKA', 'pdfPreviewAKA', 'fileNameDokumenAKA')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenAKA" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Dokumen Akta Kelahiran Anak Angkat --}}

                    </div>
                </div>
            </div>
            {{-- End Data Pengangkatan Anak --}}

            {{-- Section Data Orang Tua Kandung --}}
            <div class="section-divider">
                <span>DATA ORANG TUA KANDUNG</span>
            </div>
            {{-- End Section Data Orang Tua Kandung --}}

            {{-- Data Orang Tua Kandung  --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-user-friends me-2"></i>Data Orang Tua Kandung
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Nama Lengkap Ibu Kandung --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_ibu_kandung" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Ibu Kandung
                            </label>
                            <input type="text" class="form-control @error('nama_lengkap_ibu_kandung') is-invalid @enderror" name="nama_lengkap_ibu_kandung" id="nama_lengkap_ibu_kandung"
                                placeholder="Nama Lengkap Ibu Kandung">
                                @error('nama_lengkap_ibu_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nama Lengkap Ibu Kandung --}}

                        {{-- Nama Lengkap Ayah Kandung --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_ayah_kandung" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Ayah Kandung
                            </label>
                            <input type="text" class="form-control @error('nama_lengkap_ayah_kandung') is-invalid @enderror" name="nama_lengkap_ayah_kandung" id="nama_lengkap_ayah_kandung"
                                placeholder="Nama Lengkap Ayah Kandung">
                                @error('nama_lengkap_ayah_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nama Lengkap Ayah Kandung --}}

                        {{-- NIK Ibu Kandung --}}
                        <div class="col-md-6">
                            <label for="nik_ibu_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Ibu Kandung
                            </label>
                            <input type="number" class="form-control @error('nik_ibu_kandung') is-invalid @enderror" name="nik_ibu_kandung" id="nik_ibu_kandung"
                                placeholder="NIK Ibu Kandung">
                                @error('nik_ibu_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End NIK Ibu Kandung --}}

                        {{-- NIK Ayah Kandung --}}
                        <div class="col-md-6">
                            <label for="nik_ayah_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Ayah Kandung
                            </label>
                            <input type="number" class="form-control @error('nik_ayah_kandung') is-invalid @enderror" name="nik_ayah_kandung" id="nik_ayah_kandung"
                                placeholder="NIK Ayah Kandung">
                                @error('nik_ayah_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End NIK Ayah Kandung --}}

                        {{-- Tanggal Lahir Ibu Kandung --}}
                        <div class="col-md-6">
                            <label for="tanggal_lahir_ibu_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tanggal Lahir Ibu Kandung
                            </label>
                            <input type="date" class="form-control @error('tanggal_lahir_ibu_kandung') is-invalid @enderror" name="tanggal_lahir_ibu_kandung" id="tanggal_lahir_ibu_kandung"
                                placeholder="Tanggal Lahir Ibu Kandung">
                                @error('tanggal_lahir_ibu_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tanggal Lahir Ibu Kandung --}}

                        {{-- Tanggal Lahir Ayah Kandung --}}
                        <div class="col-md-6">
                            <label for="tanggal_lahir_ayah_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tanggal Lahir Ayah Kandung
                            </label>
                            <input type="date" class="form-control @error('tanggal_lahir_ayah_kandung') is-invalid @enderror" name="tanggal_lahir_ayah_kandung" id="tanggal_lahir_ayah_kandung"
                                placeholder="Tanggal Lahir Ayah Kandung">
                                @error('tanggal_lahir_ayah_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tanggal Lahir Ayah Kandung --}}

                        {{-- Tempat Lahir Ibu Kandung --}}
                        <div class="col-md-6">
                            <label for="tempat_lahir_ibu_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tempat Lahir Ibu Kandung
                            </label>
                            <input type="text" class="form-control @error('tempat_lahir_ibu_kandung') is-invalid @enderror" name="tempat_lahir_ibu_kandung" id="tempat_lahir_ibu_kandung"
                                placeholder="Tempat Lahir Ibu Kandung">
                                @error('tempat_lahir_ibu_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tempat Lahir Ibu Kandung --}}

                        {{-- Tempat Lahir Ayah Kandung --}}
                        <div class="col-md-6">
                            <label for="tempat_lahir_ayah_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tempat Lahir Ayah Kandung
                            </label>
                            <input type="text" class="form-control @error('tempat_lahir_ayah_kandung') is-invalid @enderror" name="tempat_lahir_ayah_kandung" id="tempat_lahir_ayah_kandung"
                                placeholder="Tempat Lahir Ayah Kandung">
                                @error('tempat_lahir_ayah_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tempat Lahir Ayah Kandung --}}

                        {{-- Kewarganegaraan Ibu Kandung --}}
                        <div class="col-md-6">
                            <label for="kewarganegaraan_ibu_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Kewarganegaraan Ibu Kandung
                            </label>
                            <input type="text" class="form-control @error('kewarganegaraan_ibu_kandung') is-invalid @enderror" name="kewarganegaraan_ibu_kandung" id="kewarganegaraan_ibu_kandung"
                                placeholder="Kewarganegaraan Ibu Kandung">
                                @error('kewarganegaraan_ibu_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Kewarganegaraan Ibu Kandung --}}

                        {{-- Kewarganegaraan Ayah Kandung --}}
                        <div class="col-md-6">
                            <label for="kewarganegaraan_ayah_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Kewarganegaraan Ayah Kandung
                            </label>
                            <input type="text" class="form-control @error('kewarganegaraan_ayah_kandung') is-invalid @enderror" name="kewarganegaraan_ayah_kandung" id="kewarganegaraan_ayah_kandung"
                                placeholder="Kewarganegaraan Ayah Kandung">
                                @error('kewarganegaraan_ayah_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Kewarganegaraan Ayah Kandung --}}

                        {{-- Nomor Akta Perkawinan Kandung --}}
                        <div class="col-md-6">
                            <label for="nomor_akta_perkawinan_kandung" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Nomor Akta Perkawinan 
                            </label>
                            <input type="text" class="form-control @error('nomor_akta_perkawinan_kandung') is-invalid @enderror" name="nomor_akta_perkawinan_kandung" id="nomor_akta_perkawinan_kandung"
                                placeholder="Nomor Akta Perkawinan Kandung">
                                @error('nomor_akta_perkawinan_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nomor Akta Perkawinan Kandung --}}

                        {{-- Dokumen Akta Perkawinan Orang Tua Kandung --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Akta Perkawinan Orang Tua Kandung</h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('akta_perkawinan_kandung') is-invalid @enderror" id="unggahDokumenAPK"
                                    name="akta_perkawinan_kandung" accept=".pdf"
                                    onchange="previewPDF(this, 'previewDokumenAPK', 'pdfPreviewAPK', 'fileNameDokumenAPK')">
                                    @error('akta_perkawinan_kandung')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                            <div id="previewDokumenAPK" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreviewAPK" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF('unggahDokumenAPK', 'previewDokumenAPK', 'pdfPreviewAPK', 'fileNameDokumenAPK')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenAPK" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Dokumen Akta Perkawinan Orang Tua Kandung --}}

                    </div>
                </div>
            </div>
            {{-- End Data Orang Tua Kandung --}}

            {{-- Section Data Orang Tua Angkat --}}
            <div class="section-divider">
                <span>DATA ORANG TUA ANGKAT</span>
            </div>
            {{-- End Section Data Orang Tua Angkat --}}

            {{-- Data Orang Tua Angkat  --}}
            <div class="card mb-4 position-relative">
                <div class="card-header-custom">
                    <i class="fas fa-user-friends me-2"></i>Data Orang Tua Angkat
                </div>
                <div class="card-body">
                    <div class="row g-4">

                        {{-- Nama Lengkap Ibu Angkat --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_ibu_angkat" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Ibu Angkat
                            </label>
                            <input type="text" class="form-control @error('nama_lengkap_ibu_angkat') is-invalid @enderror" name="nama_lengkap_ibu_angkat" id="nama_lengkap_ibu_angkat"
                                placeholder="Nama Lengkap Ibu Angkat">
                                @error('nama_lengkap_ibu_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nama Lengkap Ibu Angkat --}}

                        {{-- Nama Lengkap Ayah Angkat --}}
                        <div class="col-md-6">
                            <label for="nama_lengkap_ayah_angkat" class="form-label">
                                <i class="fas fa-user me-2"></i>Nama Lengkap Ayah Angkat
                            </label>
                            <input type="text" class="form-control @error('nama_lengkap_ayah_angkat') is-invalid @enderror" name="nama_lengkap_ayah_angkat" id="nama_lengkap_ayah_angkat"
                                placeholder="Nama Lengkap Ayah Angkat">
                                @error('nama_lengkap_ayah_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nama Lengkap Ayah Angkat --}}

                        {{-- NIK Ibu Angkat --}}
                        <div class="col-md-6">
                            <label for="nik_ibu_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Ibu Angkat
                            </label>
                            <input type="number" class="form-control @error('nik_ibu_angkat') is-invalid @enderror" name="nik_ibu_angkat" id="nik_ibu_angkat"
                                placeholder="NIK Ibu Angkat">
                                @error('nik_ibu_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End NIK Ibu Angkat --}}

                        {{-- NIK Ayah Angkat --}}
                        <div class="col-md-6">
                            <label for="nik_ayah_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>NIK Ayah Angkat
                            </label>
                            <input type="number" class="form-control @error('nik_ayah_angkat') is-invalid @enderror" name="nik_ayah_angkat" id="nik_ayah_angkat"
                                placeholder="NIK Ayah Angkat">
                                @error('nik_ayah_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End NIK Ayah Angkat --}}

                        {{-- Tanggal Lahir Ibu Angkat --}}
                        <div class="col-md-6">
                            <label for="tanggal_lahir_ibu_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tanggal Lahir Ibu Angkat
                            </label>
                            <input type="date" class="form-control @error('tanggal_lahir_ibu_angkat') is-invalid @enderror" name="tanggal_lahir_ibu_angkat" id="tanggal_lahir_ibu_angkat"
                                placeholder="Tanggal Lahir Ibu Angkat">
                                @error('tanggal_lahir_ibu_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tanggal Lahir Ibu Angkat --}}

                        {{-- Tanggal Lahir Ayah Angkat --}}
                        <div class="col-md-6">
                            <label for="tanggal_lahir_ayah_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tanggal Lahir Ayah Angkat
                            </label>
                            <input type="date" class="form-control @error('tanggal_lahir_ayah_angkat') is-invalid @enderror" name="tanggal_lahir_ayah_angkat" id="tanggal_lahir_ayah_angkat"
                                placeholder="Tanggal Lahir Ayah Angkat">
                                @error('tanggal_lahir_ayah_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tanggal Lahir Ayah Angkat --}}

                        {{-- Tempat Lahir Ibu Angkat --}}
                        <div class="col-md-6">
                            <label for="tempat_lahir_ibu_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tempat Lahir Ibu Angkat
                            </label>
                            <input type="text" class="form-control @error('tempat_lahir_ibu_angkat') is-invalid @enderror" name="tempat_lahir_ibu_angkat" id="tempat_lahir_ibu_angkat"
                                placeholder="Tempat Lahir Ibu Angkat">
                                @error('tempat_lahir_ibu_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tempat Lahir Ibu Angkat --}}

                        {{-- Tempat Lahir Ayah Angkat --}}
                        <div class="col-md-6">
                            <label for="tempat_lahir_ayah_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Tempat Lahir Ayah Angkat
                            </label>
                            <input type="text" class="form-control @error('tempat_lahir_ayah_angkat') is-invalid @enderror" name="tempat_lahir_ayah_angkat" id="tempat_lahir_ayah_angkat"
                                placeholder="Tempat Lahir Ayah Angkat">
                                @error('tempat_lahir_ayah_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Tempat Lahir Ayah Angkat --}}

                        {{-- Kewarganegaraan Ibu Angkat --}}
                        <div class="col-md-6">
                            <label for="kewarganegaraan_ibu_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Kewarganegaraan Ibu Angkat
                            </label>
                            <input type="text" class="form-control @error('kewarganegaraan_ibu_angkat') is-invalid @enderror" name="kewarganegaraan_ibu_angkat" id="kewarganegaraan_ibu_angkat"
                                placeholder="Kewarganegaraan Ibu Angkat">
                                @error('kewarganegaraan_ibu_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Kewarganegaraan Ibu Angkat --}}

                        {{-- Kewarganegaraan Ayah Angkat --}}
                        <div class="col-md-6">
                            <label for="kewarganegaraan_ayah_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Kewarganegaraan Ayah Angkat
                            </label>
                            <input type="text" class="form-control @error('kewarganegaraan_ayah_angkat') is-invalid @enderror" name="kewarganegaraan_ayah_angkat" id="kewarganegaraan_ayah_angkat"
                                placeholder="Kewarganegaraan Ayah Angkat">
                                @error('kewarganegaraan_ayah_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Kewarganegaraan Ayah Angkat --}}

                        {{-- Nomor Akta Perkawinan Angkat --}}
                        <div class="col-md-6">
                            <label for="nomor_akta_perkawinan_angkat" class="form-label">
                                <i class="fas fa-fingerprint me-2"></i>Nomor Akta Perkawinan 
                            </label>
                            <input type="text" class="form-control @error('nomor_akta_perkawinan_angkat') is-invalid @enderror" name="nomor_akta_perkawinan_angkat" id="nomor_akta_perkawinan_angkat"
                                placeholder="Nomor Akta Perkawinan">
                                @error('nomor_akta_perkawinan_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        {{-- End Nomor Akta Perkawinan Angkat --}}

                        {{-- Dokumen Akta Perkawinan Orang Tua Angkat --}}
                        <div class="col-md-12 mt-4">
                            <div class="upload-section">
                                <div class="mb-3 text-center">
                                    <i class="fas fa-file-pdf fa-3x text-primary mb-3"></i>
                                    <h5>Unggah Dokumen Akta Perkawinan Orang Tua Angkat</h5>
                                    <p class="text-muted">Format file: PDF (Maksimal 5MB)</p>
                                </div>
                                <input type="file" class="form-control @error('akta_perkawinan_angkat') is-invalid @enderror" id="unggahDokumenOTA"
                                    name="akta_perkawinan_angkat" accept=".pdf"
                                    onchange="previewPDF(this, 'previewDokumenOTA', 'pdfPreviewOTA', 'fileNameDokumenOTA')">
                                    @error('akta_perkawinan_angkat')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            </div>
                            <div id="previewDokumenOTA" class="mt-4 text-center d-none">
                                <div class="card">
                                    <div class="card-header">
                                        <h6><i class="fas fa-eye me-2"></i>Preview Dokumen</h6>
                                    </div>
                                    <div class="card-body">
                                        <div id="pdfPreviewOTA" style="height: 500px;"></div>
                                    </div>
                                    <div class="card-footer">
                                        <button type="button" class="btn btn-danger btn-sm"
                                            onclick="cancelUploadPDF('unggahDokumenOTA', 'previewDokumenOTA', 'pdfPreviewOTA', 'fileNameDokumenOTA')"><i
                                                class="fas fa-times me-2"></i>Batal</button>
                                        <span id="fileNameDokumenOTA" class="ms-2 fw-bold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        {{-- End Dokumen Akta Perkawinan Orang Tua Angkat --}}

                    </div>
                </div>
            </div>
            {{-- End Data Orang Tua Angkat --}}

            {{-- Button Form --}}
            <div class="d-flex justify-content-center my-5">
                <button type="button" class="btn btn-secondary mx-2"
                    onclick="window.location.href='{{ route('pengangkatananak.syarat') }}'"><i
                        class="fas fa-arrow-left me-2"></i>Kembali</button>
                <button type="submit" class="btn btn-primary mx-2"><i class="fas fa-paper-plane me-2"></i>Kirim
                    Permohonan</button>
            </div>
            {{-- End Button Form --}}

        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        // JavaScript untuk Tanda Tangan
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

</html>
