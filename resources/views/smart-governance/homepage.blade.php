<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Governance - Smart Village</title>
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Link AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    {{-- Sweet Alert --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    {{-- End Sweet Alert --}}

    <style>
        :root {
            --primary-color: #1a8754;
            --primary-dark: #146c43;
            --primary-light: #d1e7dd;
            --accent-color: #ffc107;
            --dark-color: #212529;
            --light-color: #f8f9fa;
            --shadow: 0 5px 15px rgba(3, 3, 3, 0.1);
            --transition: all 0.3s ease;
            --primary-green: #4a7c59;
            --secondary-green: #3d5e47;
            --light-green: #5a8a6b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            overflow-x: hidden;
            margin: 0;
            padding: 0;
        }

        /* Navigation */
        .navbar {
            background-color: var(--primary-color);
            box-shadow: var(--shadow);
            padding: 15px 0;
        }

        .navbar-brand img {
            height: 40px;
        }

        /* Hero Section */
        .hero-section {
            background-image:
                linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.3)),
                url('{{ asset('img/governancebg.png') }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            min-height: 100vh;
            padding: 120px 0;
            position: relative;
            color: white;
            border-bottom: 5px solid var(--primary-color);
            display: flex;
            align-items: center;
        }

        /* Overlay untuk memastikan gambar full cover */
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('{{ asset('img/governancebg.png') }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
            z-index: 1;
        }

        .hero-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(34, 139, 34, 0.7), rgba(0, 0, 0, 0.4));
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
        }

        .text-gov {
            color: #ffffff;
            font-weight: 700;
            letter-spacing: 1px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
        }

        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 600px;
            margin-bottom: 30px;
            line-height: 1.8;
            color: #ffffff;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
        }

        .accent-line {
            width: 80px;
            height: 5px;
            background-color: var(--accent-color);
            margin: 20px 0;
        }

        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .hero-section {
                background-attachment: scroll;
                min-height: 80vh;
                padding: 80px 0;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .text-gov {
                font-size: 2.5rem;
            }
        }

        /* End Hero Section */

        /* Contact Button */
        .contact-btn {
            background-color: var(--primary-color);
            color: white;
            padding: 12px 30px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 1px;
            border: none;
            border-radius: 5px;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .contact-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.15);
        }

        /* Features Section */
        .features-section {
            background-color: var(--primary-light);
            padding: 80px 0;
            position: relative;
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
            color: var(--primary-color);
            font-weight: 700;
            font-size: 2.5rem;
        }

        .feature-card {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: var(--shadow);
            height: 100%;
            transition: var(--transition);
            margin-bottom: 30px;
            border-bottom: 4px solid var(--primary-color);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 20px;
            background-color: var(--primary-light);
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            text-align: center;
            margin: 0 auto 25px;
        }

        .feature-title {
            color: var(--primary-dark);
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        .feature-text {
            color: var(--dark-color);
            font-size: 0.95rem;
            opacity: 0.8;
        }

        /* Services Section */
        .services-section {
            padding: 80px 0;
            background-color: var(--light-color);
        }

        .layanan-title {
            text-align: center;
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 60px;
            color: var(--primary-color);
            position: relative;
        }

        .layanan-title span {
            position: relative;
            display: inline-block;
        }

        .layanan-title span::after {
            content: "";
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background-color: var(--accent-color);
        }

        /* Compact Service Card */
        .service-card {
            background-color: white;
            border-radius: 15px;
            border: none;
            box-shadow: var(--shadow);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background-color: var(--primary-color);
        }

        /* Service Header */
        .service-header {
            position: relative;
            padding: 25px 25px 0 25px;
            text-align: center;
        }

        .service-img-compact {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: 50%;
            overflow: hidden;
        }

        .service-img-compact img {
            max-width: 80px;
            max-height: 80px;
            object-fit: contain;
            transition: var(--transition);
        }

        .service-card:hover .service-img-compact img {
            transform: scale(1.1);
        }

        .service-badge {
            position: absolute;
            top: 15px;
            right: 15px;
        }

        /* Service Body */
        .service-body {
            padding: 0 25px 20px 25px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .service-title {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 15px;
            font-size: 1.5rem;
            text-align: center;
        }

        .service-desc {
            color: var(--dark-color);
            margin-bottom: 15px;
            font-size: 0.95rem;
            opacity: 0.8;
            line-height: 1.6;
            text-align: center;
            flex-grow: 1;
        }

        .service-features {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid #e9ecef;
            text-align: center;
        }

        /* Service Footer */
        .service-footer {
            padding: 0 25px 25px 25px;
        }

        .layanan-btn {
            background-color: var(--primary-color);
            color: white;
            border-radius: 8px;
            padding: 12px 20px;
            font-size: 0.95rem;
            font-weight: 600;
            border: none;
            box-shadow: var(--shadow);
            transition: var(--transition);
            width: 100%;
        }

        .layanan-btn:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.15);
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .services-section {
                padding: 60px 0;
            }

            .layanan-title {
                font-size: 2rem;
                margin-bottom: 40px;
            }

            .service-img-compact {
                width: 100px;
                height: 100px;
            }

            .service-img-compact img {
                max-width: 60px;
                max-height: 60px;
            }

            .service-title {
                font-size: 1.3rem;
            }

            .service-desc {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .service-features {
                font-size: 0.8rem;
            }

            .service-features i {
                display: block;
                margin: 2px 0;
            }
        }

        /* End Services Section */

        /* WhatsApp Button */
        .whatsapp-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background-color: #25d366;
            color: white;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            transition: var(--transition);
            z-index: 1000;
        }

        .whatsapp-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
        }

        /* Footer */
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 40px 0;
            text-align: center;
        }

        .footer-text {
            opacity: 0.8;
        }

        /* Animation Additions */
        .fade-up {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease;
        }

        .fade-up.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Stats counter */
        .stats-section {
            background-color: var(--primary-color);
            color: white;
            padding: 60px 0;
        }

        .counter-box {
            text-align: center;
            padding: 20px;
        }

        .counter-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--accent-color);
            margin-bottom: 10px;
        }

        .counter-text {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* CSS Navbar */
        .navbar {
            background-color: var(--primary-dark) !important;
            transition: var(--transition);
            padding: 0.8rem 0;
        }

        .navbar-brand {
            color: white;
            font-weight: bold;
        }

        .navbar-brand:hover {
            color: var(--light-color);
        }

        .nav-link {
            color: white !important;
            font-weight: 500;
            transition: var(--transition);
            border-bottom: 2px solid transparent;
            padding-bottom: 0.3rem;
        }

        .nav-link:hover,
        .nav-link:focus {
            color: var(--accent-color) !important;
            border-bottom: 2px solid var(--accent-color);
        }

        .dropdown-menu {
            border: none;
            box-shadow: var(--shadow);
            border-radius: 0.5rem;
            padding: 0.5rem 0;
            margin-top: 0.5rem;
        }

        .dropdown-item {
            transition: var(--transition);
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
        }

        .dropdown-item:hover {
            background-color: var(--primary-light);
            color: var(--primary-dark);
        }

        .dropdown-item.text-danger:hover {
            background-color: rgba(220, 53, 69, 0.1);
        }

        .profile-image {
            border: 2px solid white;
            transition: var(--transition);
        }

        .nav-link:hover .profile-image {
            border: 2px solid var(--accent-color);
        }

        #profile-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Navbar Shadow dan efek pada Scroll */
        .navbar-scrolled {
            box-shadow: var(--shadow);
            padding: 0.5rem 0;
        }

        /* Kompensasi fixed navbar */
        body {
            padding-top: 70px;
        }

        /* Untuk tampilan mobile */
        @media (max-width: 992px) {
            .navbar-nav {
                padding: 1rem 0;
            }

            .nav-link {
                padding: 0.5rem 0;
            }
        }

        /* End CSS Navbar */
    </style>
</head>

<body>

    {{-- NavBar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top shadow-sm">
        <div class="container">
            <!-- Logo Tech Desa -->
            <a class="navbar-brand" href="#">
                <img src="{{ asset('img/logotd.png') }}" alt="Tech Desa" height="40">
                <span class="ms-2 fw-bold text-white">Tech Desa</span>
            </a>

            <!-- Toggler untuk tampilan mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Menu Navbar -->
            <div class="collapse navbar-collapse" id="navbarContent">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link mx-2" href="{{ route('berandasisduk') }}">SISDUK</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link mx-2" href="{{ route('pengaduandesa.syarat') }}">PEDAS</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle mx-2" href="#" id="layananDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            LAYANAN
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="layananDropdown">
                            <li><a class="dropdown-item" href="#">Layanan 1</a></li>
                            <li><a class="dropdown-item" href="#">Layanan 2</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Layanan Lainnya</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown ms-2">
                        <a class="nav-link d-flex align-items-center" href="#" id="profileDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="profile-image rounded-circle d-flex align-items-center justify-content-center me-2"
                                style="width: 35px; height: 35px; overflow: hidden;">
                                {{-- PERBAIKAN: Gunakan logika kondisional untuk foto profil --}}
                                <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('img/lebron.jpg') }}"
                                    alt="Profil" class="img-fluid" id="profile-photo"
                                    style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <span>
                                @auth
                                    {{ Auth::user()->name }}
                                @endauth
                            </span>
                            <i class="bi bi-chevron-down ms-1 small"></i>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i
                                        class="bi bi-person me-2"></i>Lihat
                                    Profil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Pengaturan</a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <a class="dropdown-item text-danger" href="#"
                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="bi bi-box-arrow-right me-2"></i>Log Out
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    {{-- End NavBar --}}

    {{-- Hero Section --}}
    <section class="hero-section">
        <div class="container hero-content">
            <div class="row">
                <div class="col-lg-7 col-xl-6">
                    <p class="mb-2 text-uppercase fw-bold" data-aos="fade-up" data-aos-duration="800">Welcome to</p>
                    <h1 data-aos="fade-up" data-aos-duration="1000" data-aos-delay="100"
                        class="text-gov display-3 fw-bold mb-3">Smart
                        Governance</h1>
                    <div class="accent-line" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200"></div>
                    <p data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300" class="hero-subtitle mb-5">
                        Wujudkan tata kelola pemerintahan yang lebih mudah, transparan, dan efisien bersama Smart
                        Governance. Solusi digital untuk desa yang maju.
                    </p>
                    <!-- Button tanpa AOS atau dengan delay minimal -->
                    <div class="button-container" data-aos="fade-up" data-aos-duration="800" data-aos-delay="400">
                        <a href="#layanan">
                            <button class="contact-btn">EXPLORE LAYANAN <i
                                    class="fas fa-arrow-right ms-2"></i></button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- End Hero Section --}}

    {{-- Services Section --}}
    <section id="layanan" class="services-section">
        <div class="container">
            <h2 class="layanan-title" data-aos="fade-up" data-aos-duration="1000"><span>LAYANAN KAMI</span></h2>

            <div class="row">
                {{-- SISDUK Service Card --}}
                <div class="col-lg-6 col-md-12 mb-4" data-aos="fade-up" data-aos-duration="1200">
                    <div class="service-card h-100">
                        <div class="service-header">
                            <div class="service-img-compact">
                                <img src="{{ asset('img/keabsahan.png') }}" alt="SISDUK" class="img-fluid">
                            </div>
                            <div class="service-badge">
                                <span class="badge bg-warning text-dark">Popular</span>
                            </div>
                        </div>
                        <div class="service-body">
                            <h3 class="service-title">SISDUK</h3>
                            <p class="service-desc">
                                Sistem Informasi Dokumen Kependudukan untuk pelayanan administrasi yang cepat dan
                                efisien.
                                Akses akta kelahiran, kartu keluarga, dan dokumen penting lainnya dengan mudah.
                            </p>
                            <div class="service-features">
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success me-1"></i> Akta Kelahiran
                                    <i class="fas fa-check-circle text-success me-1 ms-2"></i> Kartu Keluarga
                                    <i class="fas fa-check-circle text-success me-1 ms-2"></i> Akta Kematian
                                </small>
                            </div>
                        </div>
                        <div class="service-footer">
                            <button class="layanan-btn w-100"
                                onclick="window.location.href='{{ route('berandasisduk') }}'">
                                <i class="fas fa-file-alt me-2"></i> Akses Layanan
                            </button>
                        </div>
                    </div>
                </div>

                {{-- PEDAS Service Card --}}
                <div class="col-lg-6 col-md-12 mb-4" data-aos="fade-up" data-aos-duration="1400">
                    <div class="service-card h-100">
                        <div class="service-header">
                            <div class="service-img-compact">
                                <img src="{{ asset('img/AsDes.png') }}" alt="PeDas" class="img-fluid">
                            </div>
                        </div>
                        <div class="service-body">
                            <h3 class="service-title">Pengaduan Desa (PeDas)</h3>
                            <p class="service-desc">
                                Jembatan aspirasi masyarakat untuk desa yang lebih baik. Sampaikan kritik, saran,
                                dan pengaduan Anda untuk pembangunan desa yang lebih maju.
                            </p>
                            <div class="service-features">
                                <small class="text-muted">
                                    <i class="fas fa-check-circle text-success me-1"></i> Aspirasi Masyarakat
                                    <i class="fas fa-check-circle text-success me-1 ms-2"></i> Kritik & Saran
                                    <i class="fas fa-check-circle text-success me-1 ms-2"></i> Pengaduan Online
                                </small>
                            </div>
                        </div>
                        <div class="service-footer">
                            <button class="layanan-btn w-100"
                                onclick="window.location.href='{{ route('pengaduandesa.syarat') }}'">
                                <i class="fas fa-comments me-2"></i> Akses Layanan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- End Services Section --}}

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1000">
                    <div class="counter-box">
                        <div class="counter-number">500+</div>
                        <div class="counter-text">Dokumen Terproses</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1300">
                    <div class="counter-box">
                        <div class="counter-number">15</div>
                        <div class="counter-text">Menit Rata-rata Pemrosesan</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1600">
                    <div class="counter-box">
                        <div class="counter-number">98%</div>
                        <div class="counter-text">Kepuasan Warga</div>
                    </div>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1900">
                    <div class="counter-box">
                        <div class="counter-number">24/7</div>
                        <div class="counter-text">Layanan Tersedia</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up" data-aos-duration="1000">Keunggulan Kami</h2>
            <div class="row">
                <!-- Speed & Efficiency -->
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1200">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-running"></i>
                        </div>
                        <h3 class="feature-title">Speed & Efficiency</h3>
                        <p class="feature-text">
                            Layanan yang cepat dan bisa dilakukan dimana saja, kapan saja, dan tidak terikat waktu.
                        </p>
                    </div>
                </div>
                <!-- End -->

                <!-- Safe & Secure -->
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1400">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Safe & Secure</h3>
                        <p class="feature-text">
                            Memprioritaskan keamanan data warga desa, dan memastikan setiap informasi pribadi tetap aman
                            dan terlindungi.
                        </p>
                    </div>
                </div>
                <!-- End -->

                <!-- Accountability -->
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1600">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-balance-scale"></i>
                        </div>
                        <h3 class="feature-title">Accountability</h3>
                        <p class="feature-text">
                            Menjamin akuntabilitas dalam setiap kepengurusan, memungkinkan warga untuk memantau proses
                            administrasi secara real-time.
                        </p>
                    </div>
                </div>
                <!-- End -->

                <!-- Cohesiveness -->
                <div class="col-md-3" data-aos="fade-up" data-aos-duration="1800">
                    <div class="feature-card text-center">
                        <div class="feature-icon">
                            <i class="fas fa-thumbs-up"></i>
                        </div>
                        <h3 class="feature-title">Cohesiveness</h3>
                        <p class="feature-text">
                            Menciptakan keterpaduan layanan dari tingkat desa hingga pemerintah pusat, memastikan
                            administrasi berjalan lancar.
                        </p>
                    </div>
                </div>
                <!-- End -->
            </div>
        </div>
    </section>

    {{-- Call to Action --}}
    <section class="py-5" style="background-color: var(--primary-dark);">
        <div class="container text-center" data-aos="fade-up" data-aos-duration="1000">
            <h2 class="text-white mb-4">Siap Mewujudkan Desa Digital?</h2>
            <p class="text-white-50 mb-4">Bergabunglah bersama kami untuk menciptakan desa yang lebih maju dan modern
            </p>
            <button class="btn btn-warning btn-lg px-4 py-2 fw-bold"><a href="https://api.whatsapp.com/send/?phone=6281217376263&text&type=phone_number&app_absent=0">HUBUNGI KAMI</a></button>
        </div>
    </section>
    {{-- Call to Action --}}

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <p class="footer-text">© 2025 Smart Governance - Smart Village. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Button -->
    <a href="https://wa.me/6281217376263" class="whatsapp-btn">
        <i class="fab fa-whatsapp"></i>
    </a>

    <!-- Bootstrap 5.3 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- JavaScript AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    {{-- Link Sweet Alert JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- End Link Sweet Alert JS --}}

    <script>
        AOS.init();

        // Counter animation
        const counterElements = document.querySelectorAll('.counter-number');

        const options = {
            threshold: 0.7
        };

        const observer = new IntersectionObserver(function(entries, observer) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const value = element.innerText;

                    if (value.includes('+')) {
                        const numericValue = parseInt(value);
                        count(element, numericValue);
                    } else if (value.includes('%')) {
                        const numericValue = parseInt(value);
                        count(element, numericValue, '%');
                    } else if (value.includes('/')) {
                        // Don't animate special formats like 24/7
                        return;
                    } else {
                        const numericValue = parseInt(value);
                        count(element, numericValue);
                    }

                    observer.unobserve(element);
                }
            });
        }, options);

        counterElements.forEach(el => {
            observer.observe(el);
        });

        function count(element, target, suffix = '') {
            let current = 0;
            const increment = target / 50; // Adjust for animation speed
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target + (suffix ? suffix : (element.innerText.includes('+') ? '+' : ''));
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current) + (suffix ? suffix : (element.innerText.includes(
                        '+') ? '+' : ''));
                }
            }, 30);
        }
    </script>

    {{-- JS Sweet Alert --}}
    <script>
        @if (session('success'))
            Swal.fire({
                icon: 'success',
                iconColor: '#10B981',
                title: '<span style="font-weight: 600; font-size: 1.25rem">Berhasil!</span>',
                html: '<div style="font-size: 1rem; color: #444">{{ session('success') }}</div>',
                background: '#fff',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                toast: true,
                position: 'bottom-end',
                showClass: {
                    popup: 'animate_animated animatefadeInRight animate_faster'
                },
                hideClass: {
                    popup: 'animate_animated animatefadeOutRight animate_faster'
                },
                customClass: {
                    popup: 'rounded-lg shadow-md'
                },
                padding: '1em'
            });
        @endif

        @if (session('error'))
            Swal.fire({
                icon: 'error',
                iconColor: '#EF4444',
                title: '<span style="font-weight: 600; font-size: 1.25rem">Error!</span>',
                html: '<div style="font-size: 1rem; color: #444">{{ session('error') }}</div>',
                background: '#fff',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                toast: true,
                position: 'bottom-end',
                showClass: {
                    popup: 'animate_animated animatefadeInRight animate_faster'
                },
                hideClass: {
                    popup: 'animate_animated animatefadeOutRight animate_faster'
                },
                customClass: {
                    popup: 'rounded-lg shadow-md'
                },
                padding: '1em'
            });
        @endif

        @if (session('warning'))
            Swal.fire({
                icon: 'warning',
                iconColor: '#F59E0B',
                title: '<span style="font-weight: 600; font-size: 1.25rem">Peringatan!</span>',
                html: '<div style="font-size: 1rem; color: #444">{{ session('warning') }}</div>',
                background: '#fff',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                toast: true,
                position: 'bottom-end',
                showClass: {
                    popup: 'animate_animated animatefadeInRight animate_faster'
                },
                hideClass: {
                    popup: 'animate_animated animatefadeOutRight animate_faster'
                },
                customClass: {
                    popup: 'rounded-lg shadow-md'
                },
                padding: '1em'
            });
        @endif

        @if (session('info'))
            Swal.fire({
                icon: 'info',
                iconColor: '#3B82F6',
                title: '<span style="font-weight: 600; font-size: 1.25rem">Info!</span>',
                html: '<div style="font-size: 1rem; color: #444">{{ session('info') }}</div>',
                background: '#fff',
                showConfirmButton: false,
                timer: 5000,
                timerProgressBar: true,
                toast: true,
                position: 'bottom-end',
                showClass: {
                    popup: 'animate_animated animatefadeInRight animate_faster'
                },
                hideClass: {
                    popup: 'animate_animated animatefadeOutRight animate_faster'
                },
                customClass: {
                    popup: 'rounded-lg shadow-md'
                },
                padding: '1em'
            });
        @endif
    </script>
    {{-- End JS Sweet Alert --}}

    {{-- JS NavBar --}}
    <script>
        // JavaScript untuk efek scroll pada navbar
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi scroll navbar
            function handleScroll() {
                const navbar = document.querySelector('.navbar');

                if (window.scrollY > 50) {
                    navbar.classList.add('navbar-scrolled');
                } else {
                    navbar.classList.remove('navbar-scrolled');
                }
            }

            // Panggil fungsi saat halaman dimuat untuk mengatur status awal
            handleScroll();

            // Tambahkan event listener untuk scroll
            window.addEventListener('scroll', handleScroll);

            // Aktifkan dropdown pada hover (opsional)
            const dropdowns = document.querySelectorAll('.dropdown');

            dropdowns.forEach(dropdown => {
                dropdown.addEventListener('mouseenter', function() {
                    if (window.innerWidth > 992) {
                        const dropdownMenu = this.querySelector('.dropdown-menu');
                        dropdownMenu.classList.add('show');
                    }
                });

                dropdown.addEventListener('mouseleave', function() {
                    if (window.innerWidth > 992) {
                        const dropdownMenu = this.querySelector('.dropdown-menu');
                        dropdownMenu.classList.remove('show');
                    }
                });
            });
        });
    </script>
    {{-- End JS NavBar --}}

    {{-- JS Sweet Alert Log Out --}}
    <script>
        function confirmLogout() {
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Anda akan keluar dari sistem!",
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#1a8754',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Logout!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            });
        }
    </script>
    {{-- End JS Sweet Alert Log Out --}}
</body>

</html>
