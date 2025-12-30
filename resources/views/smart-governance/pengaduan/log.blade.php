<!DOCTYPE html>
<html lang="en">

{{-- log.blade.php milik folder pengaduan --}}
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log PeDas</title>
    <!-- Bootstrap CSS (v5.3) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Custom CSS -->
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
            background-color: #f7f9fc;
            font-family: 'Poppins', sans-serif;
        }

        .header-section {
            background: linear-gradient(to right, var(--primary-dark), var(--primary-color));
            color: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .header-section::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.2) 0%, rgba(255, 255, 255, 0) 70%);
            transform: rotate(30deg);
        }

        .page-title {
            font-weight: 700;
            margin-bottom: 0.5rem;
            position: relative;
            z-index: 2;
        }

        .nav-buttons .btn {
            border-radius: 50px;
            padding: 0.5rem 1.5rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow);
        }

        .nav-buttons .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            color: var(--dark-color);
        }

        .nav-buttons .btn-primary:hover {
            background-color: #e0a800;
            border-color: #e0a800;
            transform: translateY(-3px);
        }

        .nav-buttons .btn-secondary {
            background-color: white;
            border-color: white;
            color: var(--primary-color);
        }

        .nav-buttons .btn-secondary:hover {
            background-color: #f0f0f0;
            border-color: #f0f0f0;
            transform: translateY(-3px);
        }

        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.08);
        }

        .alert-success {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            border-left: 5px solid var(--primary-color);
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border-left: 5px solid #dc3545;
        }

        .data-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }

        .data-table .table {
            margin-bottom: 0;
        }

        .table thead {
            background: linear-gradient(to right, var(--primary-color), var(--primary-dark));
            color: white;
        }

        .table thead th {
            border: none;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
            padding: 1rem;
        }

        .table tbody tr {
            transition: var(--transition);
        }

        .table tbody tr:hover {
            background-color: rgba(209, 231, 221, 0.2);
        }

        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f0f0f0;
        }

        .badge {
            padding: 0.5rem 1rem;
            font-weight: 500;
            border-radius: 50px;
        }

        .badge.bg-warning {
            background-color: #fff3cd !important;
            color: #856404 !important;
        }

        .badge.bg-success {
            background-color: var(--primary-light) !important;
            color: var(--primary-dark) !important;
        }

        .badge.bg-danger {
            background-color: #f8d7da !important;
            color: #842029 !important;
        }

        .btn-group .btn {
            border-radius: 8px;
            margin: 0 3px;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-danger {
            background-color: #f5365c;
            border-color: #f5365c;
        }

        .btn-danger:hover {
            background-color: #d92550;
            border-color: #d92550;
            transform: translateY(-2px);
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .empty-state {
            padding: 3rem;
            text-align: center;
            color: #6c757d;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #dee2e6;
        }

        /* Custom scrollbar */
        .table-responsive::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        .table-responsive::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }

        .table-responsive::-webkit-scrollbar-thumb:hover {
            background: var(--primary-color);
        }

        /* Fancy animations */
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

        .fade-in {
            animation: fadeIn 0.6s ease forwards;
        }

        .fade-in-delay-1 {
            animation: fadeIn 0.6s ease forwards;
            animation-delay: 0.2s;
            opacity: 0;
        }

        .fade-in-delay-2 {
            animation: fadeIn 0.6s ease forwards;
            animation-delay: 0.4s;
            opacity: 0;
        }
    </style>
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body>

    <!-- Log SisDuk -->
    <div class="container py-5">
        <div class="header-section fade-in">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1 class="page-title mb-0">Log Pengaduan Desa</h1>
                    <p class="text-white-50 mb-md-0">Pantau dan kelola semua log Pengaduan Anda</p>
                </div>
                <div class="col-md-6">
                    <div class="nav-buttons text-md-end mt-3 mt-md-0">
                        <a href="{{ route('pengaduandesa.syarat') }}" class="btn btn-primary me-2">
                            <i class="bi bi-house-fill me-1"></i> Beranda PeDas
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pesan Sukses -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show fade-in-delay-1" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                    <div>
                        <strong>Berhasil!</strong> {{ session('success') }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Pesan Error -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show fade-in-delay-1" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                    <div>
                        <strong>Error!</strong> {{ session('error') }}
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Pesan Validasi Error -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show fade-in-delay-1" role="alert">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-4"></i>
                    <div>
                        <strong>Error Validasi:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="data-table fade-in-delay-2">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th scope="col" class="text-center" width="5%">No</th>
                            <th scope="col" width="20%">Nama Pengaduan</th>
                            <th scope="col" width="15%">Nama Pemohon</th>
                            <th scope="col" class="text-center" width="10%">Status</th>
                            <th scope="col" class="text-center" width="15%">Aksi</th>
                            <th scope="col" width="25%">Respon</th> <!-- Diperlebar untuk button -->
                            {{-- <th scope="col" class="text-center" width="15%">Foto</th> --}}
                            {{-- <th scope="col" class="text-center" width="15%">Dokumen</th> --}}
                            <th scope="col" width="15%">Tanggal Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($PengaduanDesa as $index => $log)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>

                                {{-- Nama Pengaduan --}}
                                <td>
                                    <span class="fw-medium">{{ $log->nama_pengaduan }}</span>
                                </td>
                                {{-- End Nama Pengaduan --}}

                                {{-- Nama Pemohon --}}
                                <td>{{ $log->nama_pemohon }}</td>
                                {{-- End Nama Pemohon --}}

                                {{-- Status --}}
                                <td class="text-center">
                                    @if ($log->status == 'Proses')
                                        <span class="badge bg-warning">
                                            <i class="bi bi-hourglass-split me-1"></i> {{ $log->status }}
                                        </span>
                                    @elseif($log->status == 'Selesai')
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i> {{ $log->status }}
                                        </span>
                                    @elseif($log->status == 'Ditolak')
                                        <span class="badge bg-danger">
                                            <i class="bi bi-x-circle me-1"></i> {{ $log->status }}
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-question-circle me-1"></i> {{ $log->status }}
                                        </span>
                                    @endif
                                </td>
                                {{-- End Status --}}

                                {{-- Kolom Aksi --}}
                                <td class="text-center">
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('previewlogpedas', $log->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> Preview
                                        </a>
                                        <form action="{{ route('pengaduandesa.destroy', $log->id) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="bi bi-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                {{-- End Kolom Aksi --}}

                                {{-- Respon - UPDATED --}}
                                <td>
                                    @if ($log->respon)
                                        <div class="d-flex flex-column gap-2">
                                            <!-- Respon yang dipotong -->
                                            <div class="text-truncate" style="max-width: 180px;"
                                                title="{{ $log->respon }}">
                                                {{ Str::limit($log->respon, 50, '...') }}
                                            </div>

                                            <!-- Button Lihat Lengkap -->
                                            <a href="{{ route('pengaduandesa.detail', $log->id) }}"
                                                class="btn btn-sm btn-info">
                                                <i class="bi bi-eye-fill me-1"></i> Lihat Lengkap
                                            </a>
                                        </div>
                                    @else
                                        <div class="d-flex flex-column gap-2">
                                            <span class="text-muted fst-italic">Belum ada respon</span>

                                            <!-- Button tetap ada untuk melihat detail pengaduan -->
                                            <a href="{{ route('pengaduandesa.detail', $log->id) }}"
                                                class="btn btn-sm btn-outline-info">
                                                <i class="bi bi-eye me-1"></i> Lihat Detail
                                            </a>
                                        </div>
                                    @endif
                                </td>
                                {{-- End Respon --}}

                                {{-- Tanggal Dibuat --}}
                                <td>
                                    <i class="bi bi-calendar-date me-1 text-primary"></i>
                                    {{ $log->created_at->format('d M Y H:i') }}
                                </td>
                                {{-- End Tanggal Dibuat --}}

                            </tr>

                            {{-- Kondisi jika tidak ada Dokumen Pengaduan --}}
                        @empty
                            <tr>
                                <td colspan="9"> <!-- Update colspan karena ada 9 kolom -->
                                    <div class="empty-state">
                                        <i class="bi bi-inbox"></i>
                                        <h5>Tidak ada data log yang tersedia</h5>
                                        <p class="text-muted">Belum ada entri log yang ditambahkan ke sistem</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        {{-- End Kondisi Pengaduan --}}

                    </tbody>
                </table>
            </div>
        </div>
        <!-- End Log Pedas -->

        <!-- Bootstrap JS (Optional) -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

        <!-- AOS JavaScript -->
        <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
        <script>
            AOS.init();

            // Auto hide alerts after 5 seconds
            document.addEventListener('DOMContentLoaded', function() {
                setTimeout(function() {
                    const alerts = document.querySelectorAll('.alert');
                    alerts.forEach(function(alert) {
                        const bsAlert = new bootstrap.Alert(alert);
                        bsAlert.close();
                    });
                }, 5000);
            });
        </script>
</body>

</html>
