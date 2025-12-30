<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda SISDUK</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
            background-color: #f6f9ff;
            color: #333;
            padding-bottom: 40px;
        }

        .container {
            max-width: 1200px;
            padding: 0 15px;
        }

        /* Header & Navigation */
        .app-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            border-radius: 0 0 20px 20px;
            box-shadow: var(--shadow);
            text-align: center;
        }

        .app-title {
            font-weight: 700;
            margin-bottom: 5px;
            font-size: 2rem;
            display: inline-block;
            position: relative;
        }

        .app-title:after {
            content: '';
            position: absolute;
            width: 40%;
            height: 3px;
            background-color: var(--accent-color);
            bottom: -5px;
            left: 30%;
            border-radius: 10px;
        }

        .app-subtitle {
            font-weight: 300;
            font-size: 1rem;
            opacity: 0.9;
        }

        .back-button {
            padding: 10px 20px;
            margin: 15px 0;
            border-radius: 50px;
            border: none;
            background-color: white;
            text-decoration: none;
            color: var(--primary-color);
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .back-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            color: var(--primary-dark);
        }

        .back-icon {
            margin-right: 10px;
        }

        /* Section Styling */
        .section-container {
            background-color: white;
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 25px;
            margin-bottom: 30px;
            overflow: hidden;
            position: relative;
        }

        .section-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary-color), var(--primary-dark));
            border-radius: 3px;
        }

        .section-title {
            position: relative;
            color: var(--primary-color);
            font-weight: 600;
            padding-bottom: 15px;
            margin-bottom: 25px;
            border-bottom: 1px solid #eee;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 15px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 50%;
            padding: 10px;
            font-size: 1.2rem;
        }

        /* Card Styling */
        .service-card {
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            margin-bottom: 20px;
            overflow: hidden;
            height: 100%;
            position: relative;
            border: 1px solid #eee;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-light);
        }

        .card-image-container {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background-color: var(--primary-light);
            position: relative;
            overflow: hidden;
        }

        .card-image-container img {
            max-width: 80%;
            max-height: 80%;
            transition: var(--transition);
            z-index: 1;
        }

        .service-card:hover .card-image-container img {
            transform: scale(1.1);
        }

        .card-image-container::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            bottom: -75px;
            right: -75px;
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 10px;
            font-size: 1.1rem;
        }

        .card-text {
            font-size: 0.85rem;
            color: #666;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .btn-layanan {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .btn-layanan:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .btn-layanan i {
            margin-left: 8px;
            font-size: 0.8rem;
            transition: transform 0.3s ease;
        }

        .btn-layanan:hover i {
            transform: translateX(3px);
        }

        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animated {
            animation: fadeIn 0.6s ease forwards;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }

        /* Responsive */
        @media (max-width: 768px) {
            .app-title {
                font-size: 1.5rem;
            }
            
            .section-container {
                padding: 15px;
            }
            
            .card-image-container {
                height: 100px;
            }
        }
    </style>
</head>

<body>
    <div class="app-header">
        <h1 class="app-title">SISDUK</h1>
        <p class="app-subtitle">Sistem Informasi Digital Untuk Kependudukan</p>
    </div>

    <div class="container">
        <!-- Button kembali ke Beranda -->
        <a href="{{ route('homepage') }}" class="back-button">
            <i class="fas fa-arrow-left back-icon"></i>
            Beranda
        </a>
        <div class="mt-3 mb-4">
            <a href="{{ route('log.sisduk.index') }}" class="btn btn-secondary">
                <i class="bi bi-file-earmark-text"></i> Log SISDUK
            </a>
        </div>

        {{-- Pendaftaran --}}
        <div class="section-container animated delay-1">
            <h2 class="section-title"><i class="fas fa-clipboard-list"></i>Pendaftaran</h2>
            <div class="row g-4">

                {{-- Keabsahan --}}
                <div class="col-md-6">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/keabsahan.png" alt="Keabsahan">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Keabsahan</h5>
                            <p class="card-text">Layanan keabsahan dokumen untuk memverifikasi keaslian dokumen kependudukan yang Anda miliki.</p>
                            <a href="{{ route('keabsahan.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End Keabsahan --}}

                {{-- Legalisir --}}
                <div class="col-md-6">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/keabsahan.png" alt="Legalisir">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Legalisir</h5>
                            <p class="card-text">Layanan legalisir dokumen untuk keperluan resmi yang membutuhkan pengesahan dari pihak berwenang.</p>
                            <a href="{{ route('legalisir.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End Legalisir --}}

            </div>
        </div>
        {{-- End Pendaftaran --}}

        {{-- Pencatatan Sipil --}}
        <div class="section-container animated delay-2">
            <h2 class="section-title"><i class="fas fa-book"></i>Pencatatan Sipil</h2>
            <div class="row g-4">

                {{-- Akta Kelahiran --}}
                <div class="col-md-6 col-lg-4 animated delay-1">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Akta Kelahiran</h5>
                            <p class="card-text">Layanan pembuatan akta kelahiran untuk mendokumentasikan identitas resmi sejak lahir.</p>
                            <a href="{{ route('aktakelahiran.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End Akta Kelahiran --}}

                {{-- Akta Kematian --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakematian.png" alt="Akta Kematian">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Akta Kematian</h5>
                            <p class="card-text">Layanan pembuatan akta kematian untuk keperluan hukum dan administrasi kependudukan.</p>
                            <a href="{{ route('aktakematian.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End Akta Kematian --}}

                {{-- Akta Perceraian --}}
                <div class="col-md-6 col-lg-4 animated delay-3">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktaperceraian.png" alt="Akta Perceraian">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Akta Perceraian</h5>
                            <p class="card-text">Layanan pembuatan akta perceraian untuk dokumentasi status perkawinan.</p>
                            <a href="{{ route('aktaperceraian.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End Akta Perceraian --}}

                {{-- Akta Perkawinan --}}
                <div class="col-md-6 col-lg-4 animated delay-1">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktaperkawinan.png" alt="Akta Perkawinan">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Akta Perkawinan</h5>
                            <p class="card-text">Layanan pembuatan akta perkawinan untuk mendokumentasikan status pernikahan secara resmi.</p>
                            <a href="{{ route('aktaperkawinan.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End Akta Perkawinan --}}

                <!-- Perubahan Biodata Akta Perkawinan -->
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktaperkawinan.png" alt="Perubahan Biodata Akta Perkawinan">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Perubahan Biodata Akta Perkawinan</h5>
                            <p class="card-text">Layanan perubahan data pada akta perkawinan yang telah diterbitkan.</p>
                            <a href="{{ route('perubahankawin.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Perubahan Biodata Akta Perceraian -->
                <div class="col-md-6 col-lg-4 animated delay-3">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktaperceraian.png" alt="Perubahan Biodata Akta Perceraian">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Perubahan Biodata Akta Perceraian</h5>
                            <p class="card-text">Layanan perubahan data pada akta perceraian yang telah diterbitkan.</p>
                            <a href="{{ route('perubahancerai.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>

                <!-- Perubahan Biodata Akta Kematian -->
                <div class="col-md-6 col-lg-4 animated delay-1">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakematian.png" alt="Perubahan Biodata Akta Kematian">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Perubahan Biodata Akta Kematian</h5>
                            <p class="card-text">Layanan perubahan data pada akta kematian yang telah diterbitkan.</p>
                            <a href="{{ route('perubahankematian.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>

                {{-- Perubahan Biodata Akta Kelahiran --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Perubahan Biodata Akta Kelahiran</h5>
                            <p class="card-text">Layanan perubahan data pada akta kelahiran yang telah diterbitkan.</p>
                            <a href="{{ route('perubahankelahiran.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Cetak Ulang Dokumen Kependudukan --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Cetak Ulang Dokumen Kependudukan</h5>
                            <p class="card-text">Layanan Cetak Ulang Dokumen Kependudukan.</p>
                            <a href="{{ route('cudk.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Pecah Kartu Keluarga --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pecah Kartu Keluarga</h5>
                            <p class="card-text">Layanan Pecah Kartu Keluarga.</p>
                            <a href="{{ route('pecahkk.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Pengajuan KTP Elektronik --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pengajuan KTP Elektronik</h5>
                            <p class="card-text">Layanan Pengajuan KTP Elektronik.</p>
                            <a href="{{ route('pengajuanktp.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Pengajuan Gelar Akademis --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pengajuan Gelar Akademis</h5>
                            <p class="card-text">Layanan Pengajuan Gelar Akademis.</p>
                            <a href="{{ route('gelarakademis.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Pengajuan Gelar Bangsawan --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pengajuan Gelar Bangsawan</h5>
                            <p class="card-text">Layanan Pengajuan Gelar Bangsawan.</p>
                            <a href="{{ route('gelarbangsawan.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Pengajuan Gelar Keagamaan --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Perubahan Biodata Akta Kelahiran">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pengajuan Gelar Keagamaan</h5>
                            <p class="card-text">Layanan Pengajuan Gelar Keagamaan.</p>
                            <a href="{{ route('gelarkeagamaan.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

                {{-- Data Pengangkatan Anak --}}
                <div class="col-md-6 col-lg-4 animated delay-2">
                    <div class="service-card">
                        <div class="card-image-container">
                            <img src="/img/aktakelahiran.png" alt="Data Pengangkatan Anak">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Pengangkatan Anak</h5>
                            <p class="card-text">Layanan Pengajuan Pengangkatan Anak.</p>
                            <a href="{{ route('pengangkatananak.syarat') }}" class="btn btn-layanan">Klik Layanan <i class="fas fa-chevron-right"></i></a>
                        </div>
                    </div>
                </div>
                {{-- End --}}

            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>