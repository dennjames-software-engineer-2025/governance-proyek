<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Smart Governance</title>

    {{-- Link Bootstrap 5.3 --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    {{-- End Link Bootstrap 5.3 --}}

    {{-- Bootstrap Icons --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.10.0/font/bootstrap-icons.min.css"
        rel="stylesheet">
    {{-- End Bootstrap Icons --}}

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
            --shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        .sidebar {
            background-color: var(--dark-color);
            min-height: 100vh;
            transition: var(--transition);
            box-shadow: var(--shadow);
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            z-index: 999;
        }

        .sidebar.collapsed {
            margin-left: -250px;
        }

        .sidebar .nav-link {
            color: #f8f9fa;
            border-radius: 5px;
            margin: 8px 16px;
            transition: var(--transition);
            display: flex;
            align-items: center;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            font-size: 1.1rem;
            min-width: 24px;
            text-align: center;
        }

        .logo {
            padding: 20px;
            color: white;
            font-weight: bold;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .main-content {
            width: calc(100% - 250px);
            min-height: 100vh;
            transition: var(--transition);
            margin-left: 250px;
        }

        .main-content.expanded {
            width: 100%;
            margin-left: 0;
        }

        .navbar {
            background-color: white;
            box-shadow: var(--shadow);
        }

        .navbar .dropdown-toggle::after {
            display: none;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            margin-bottom: 20px;
        }

        .card:hover {
            /* transform: translateY(-5px); */
        }

        .card-header {
            border-bottom: none;
            background-color: transparent;
            padding-bottom: 0;
        }

        .card-title {
            color: var(--primary-dark);
            font-weight: bold;
        }

        .stat-card {
            background: linear-gradient(40deg, var(--primary-color), var(--primary-dark));
            color: white;
        }

        .stat-card i {
            font-size: 2rem;
            opacity: 0.8;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-warning {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
        }

        .table-container {
            background-color: white;
            border-radius: 10px;
            box-shadow: var(--shadow);
            padding: 20px;
        }

        .table thead {
            background-color: var(--primary-light);
        }

        .table thead th {
            border-bottom: none;
            color: var(--primary-dark);
            font-weight: 600;
        }

        .table td {
            vertical-align: middle;
        }

        .badge-pending {
            background-color: var(--accent-color);
        }

        .badge-approved {
            background-color: var(--primary-color);
        }

        .badge-rejected {
            background-color: #dc3545;
        }

        .profile-dropdown .dropdown-menu {
            min-width: 12rem;
            border: none;
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15);
            border-radius: .5rem;
        }

        .profile-dropdown .dropdown-item:hover {
            background-color: var(--primary-light);
        }

        .profile-pic {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .toggle-btn {
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .toggle-btn:hover {
            background: var(--primary-dark);
        }

        #sidebarCollapse {
            border: none;
            background: transparent;
            color: white;
            cursor: pointer;
            padding: 0;
            font-size: 1.5rem;
        }

        @media (max-width: 992px) {
            .sidebar {
                margin-left: -250px;
            }

            .sidebar.collapsed {
                margin-left: 0;
            }

            .main-content {
                width: 100%;
                margin-left: 0;
            }

            .main-content.expanded {
                margin-left: 0;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.7);
                z-index: 998;
                opacity: 0;
                transition: all 0.5s ease-in-out;
            }

            .sidebar-overlay.active {
                display: block;
                opacity: 1;
            }
        }

        /* CSS dropdown Admin */
        /* CSS untuk Profile Dropdown Admin */
        .profile-dropdown .nav-link {
            padding: 8px 12px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .profile-dropdown .nav-link:hover {
            background-color: rgba(0, 123, 255, 0.1);
        }

        .profile-image-container {
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .profile-image-container:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .profile-image-container {
                width: 35px !important;
                height: 35px !important;
            }

            .profile-dropdown .fw-bold {
                font-size: 14px;
            }

            .profile-dropdown .small {
                font-size: 11px;
            }
        }

        /* End */
    </style>

    @yield('styles')
</head>

<body>

    <div class="wrapper">

        {{-- Kode Sidebar --}}
        <div class="sidebar-overlay"></div>

        {{-- Sidebar --}}
        <nav id="sidebar" class="sidebar">
            <div class="logo">
                <div>Smart Governance</div>
                <button type="button" id="sidebarCollapse">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </div>
            <ul class="nav flex-column mt-4">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('halaman.index') }}"
                        class="nav-link {{ request()->routeIs('halaman.index') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                {{-- End Dashboard --}}

                {{-- Antrian SISDUK --}}
                <li class="nav-item">
                    <a href="{{ route('admin.sisduk.index') }}"
                        class="nav-link {{ request()->routeIs('admin.sisduk.index') ? 'active' : '' }}">
                        <i class="bi bi-list-check"></i>
                        <span>Antrian SISDUK</span>
                    </a>
                </li>
                {{-- End Antrian SISDUK --}}

                {{-- SuPer SISDUK --}}
                <li class="nav-item">
                    <a href="{{ route('admin.super') }}"
                        class="nav-link {{ request()->routeIs('admin.super') ? 'active' : '' }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>SuPer SISDUK</span>
                    </a>
                </li>
                {{-- End SuPer SISDUK --}}

                {{-- Antrian PEDAS --}}
                <li class="nav-item">
                    <a href="{{ route('admin.pedas.index') }}"
                        class="nav-link {{ request()->routeIs('admin.pedas.index') ? 'active' : '' }}">
                        <i class="bi bi-chat-left-dots"></i>
                        <span>Antrian PeDas</span>
                    </a>
                </li>
                {{-- End Antrian PEDAS --}}

                {{-- Button Keluar --}}
                <li class="nav-item mt-4">
                    <a href="#" class="nav-link text-danger">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </a>
                </li>
                {{-- End Button Keluar --}}

            </ul>
        </nav>
        {{-- End Kode Sidebar --}}

        {{-- Konten Utama --}}
        <div id="content" class="main-content">

            {{-- Navbar Atas --}}
            <nav class="navbar navbar-expand-lg navbar-light px-3 rounded-3 mt-3 mx-3">
                <div class="container-fluid">
                    <button type="button" id="sidebarCollapseShow" class="toggle-btn me-3">
                        <i class="bi bi-list"></i>
                    </button>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav me-auto">
                            <li class="nav-item">
                                <h4 class="mb-0 text-primary-dark">Dashboard Admin</h4>
                            </li>
                        </ul>
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown profile-dropdown">
                                <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                                    id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                    {{-- PERBAIKAN: Tambahkan container untuk foto profil --}}
                                    <div class="profile-image-container rounded-circle me-3"
                                        style="width: 40px; height: 40px; overflow: hidden; border: 2px solid #dee2e6;">
                                        <img src="{{ Auth::user()->profile_photo ? asset('storage/' . Auth::user()->profile_photo) : asset('img/lebron.jpg') }}"
                                            alt="Profil" class="img-fluid"
                                            style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>
                                    <div>
                                        <div class="fw-bold">
                                            @auth
                                                {{ Auth::user()->name }}
                                            @endauth
                                        </div>
                                        <div class="small text-muted">Administrator</div>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <div class="dropdown-item-text">
                                            <div class="fw-bold">
                                                @auth
                                                    {{ Auth::user()->name }}
                                                @endauth
                                            </div>
                                            <div class="small text-muted">
                                                @auth
                                                    {{ Auth::user()->email }}
                                                @endauth
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li><a class="dropdown-item" href="{{ route('profile.show') }}"><i
                                                class="bi bi-person me-2"></i>Profil</a></li>
                                    <li><a class="dropdown-item" href="#"><i
                                                class="bi bi-gear me-2"></i>Pengaturan</a></li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item text-danger" href="#"
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i>Log Out
                                        </a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                            class="d-none">
                                            @csrf
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
            {{-- End Navbar Atas --}}

            {{-- Dashboard Content --}}
            <div class="container-fluid mt-3">
                @yield('content')
            </div>
            {{-- End Dashboard Content --}}

        </div>
    </div>

    {{-- Bootstrap Popper --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    {{-- End Bootstrap Popper --}}

    {{-- Link Sweet Alert JS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    {{-- End Link Sweet Alert JS --}}

    <script>
        $(document).ready(function() {

            // Fungsi  toggle sidebar
            $('#sidebarCollapse').on('click', function() {
                $('#sidebar').toggleClass('collapsed');
                $('#content').toggleClass('expanded');
                $('.sidebar-overlay').toggleClass('active');

                // Ganti ikon tombol
                if ($('#sidebar').hasClass('collapsed')) {
                    $(this).find('i').removeClass('bi-chevron-left').addClass('bi-chevron-right');
                } else {
                    $(this).find('i').removeClass('bi-chevron-right').addClass('bi-chevron-left');
                }
            });

            // Tombol untuk menampilkan sidebar 
            $('#sidebarCollapseShow').on('click', function() {
                $('#sidebar').toggleClass('collapsed');
                $('#content').toggleClass('expanded');
                $('.sidebar-overlay').toggleClass('active');

                // Ganti ikon di tombol sidebar dalam
                if ($('#sidebar').hasClass('collapsed')) {
                    $('#sidebarCollapse').find('i').removeClass('bi-chevron-left').addClass(
                        'bi-chevron-right');
                } else {
                    $('#sidebarCollapse').find('i').removeClass('bi-chevron-right').addClass(
                        'bi-chevron-left');
                }
            });

            // Menutup sidebar 
            $('.sidebar-overlay').on('click', function() {
                $('#sidebar').addClass('collapsed');
                $('#content').addClass('expanded');
                $('.sidebar-overlay').removeClass('active');
                $('#sidebarCollapse').find('i').removeClass('bi-chevron-left').addClass('bi-chevron-right');
            });

            // Periksa ukuran layar saat halaman dimuat
            checkScreenSize();

            // Periksa ukuran layar saat window di-resize
            $(window).resize(function() {
                checkScreenSize();
            });

            function checkScreenSize() {
                if ($(window).width() < 992) {
                    $('#sidebar').addClass('collapsed');
                    $('#content').addClass('expanded');
                    $('#sidebarCollapse').find('i').removeClass('bi-chevron-left').addClass('bi-chevron-right');
                }
            }
        });
    </script>

    @yield('scripts')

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
</body>

</html>
