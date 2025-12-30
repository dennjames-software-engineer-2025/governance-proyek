<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Profil User - Tech Desa</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>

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
            background: linear-gradient(135deg, #e8f5e8 0%, #f0f9ff 50%, #fff8e1 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #2c3e50;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(26, 135, 84, 0.1);
        }

        .card {
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(26, 135, 84, 0.1);
            border: none;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }

        .card-header {
            border-top-left-radius: 25px;
            border-top-right-radius: 25px;
            background: linear-gradient(135deg, var(--primary-color) 0%, #2dd4bf 100%) !important;
            border: none;
            padding: 2rem;
        }

        .card-header h3 {
            font-weight: 600;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .profile-photo-container {
            position: relative;
            margin-bottom: 2rem;
        }

        .profile-photo-wrapper {
            border: 5px solid rgba(255, 255, 255, 0.9);
            border-radius: 50%;
            box-shadow: 0 10px 30px rgba(26, 135, 84, 0.2);
            transition: var(--transition);
        }

        .profile-photo-wrapper:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(26, 135, 84, 0.3);
        }

        .form-control,
        .form-select {
            border: 2px solid #e3f2fd;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            transition: var(--transition);
            background: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(26, 135, 84, 0.15);
            background: #ffffff;
        }

        .form-control:hover,
        .form-select:hover {
            border-color: #81c784;
            background: #ffffff;
        }

        .form-label {
            font-weight: 600;
            color: #37474f;
            margin-bottom: 0.5rem;
        }

        .form-label i {
            font-size: 1.1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, #2dd4bf 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(26, 135, 84, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark) 0%, #0891b2 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(26, 135, 84, 0.4);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            border-radius: 12px;
            padding: 0.75rem 2rem;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(108, 117, 125, 0.3);
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #5a6268 0%, #343a40 100%);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(108, 117, 125, 0.4);
        }

        .btn-outline-secondary {
            border: 2px solid #dee2e6;
            color: #6c757d;
            transition: var(--transition);
            border-radius: 0 12px 12px 0;
        }

        .btn-outline-secondary:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .alert-success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: var(--primary-dark);
        }

        .alert-danger {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .profile-image {
            border: 3px solid var(--primary-color);
            box-shadow: 0 4px 15px rgba(26, 135, 84, 0.2);
        }

        .invalid-feedback {
            color: #dc3545;
            font-weight: 500;
        }

        .is-invalid {
            border-color: #dc3545;
        }

        .input-group .form-control {
            border-right: none;
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .section-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
        }

        .form-floating>label {
            color: #6c757d;
            font-weight: 500;
        }

        .form-floating>.form-control:focus~label,
        .form-floating>.form-control:not(:placeholder-shown)~label,
        .form-floating>.form-select~label {
            color: var(--primary-color);
            font-weight: 600;
        }

        .small-text {
            color: #6c757d;
            font-size: 0.875rem;
        }

        /* Animations */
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

        .card {
            animation: fadeIn 0.6s ease-out;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .card-body {
                padding: 2rem 1.5rem;
            }

            .profile-photo-wrapper {
                width: 120px !important;
                height: 120px !important;
            }
        }
    </style>
</head>

<body>
    <!-- Main Content -->
    <div class="container-fluid" style="padding-top: 50px; padding-bottom: 50px;">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-header text-white text-center">
                        <h3 class="mb-2">
                            <i class="bi bi-person-gear me-2"></i>Edit Profil Pengguna
                        </h3>
                        <p class="mb-0 opacity-90">Kelola informasi profil dan data wilayah Anda</p>
                    </div>

                    <div class="card-body p-5">
                        {{-- Alert Success --}}
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        {{-- Alert Error --}}
                        @if ($errors->any())
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Terjadi kesalahan:</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            {{-- Foto Profil --}}
                            <div class="row mb-5">
                                <div class="col-12 text-center">
                                    <div class="profile-photo-container d-inline-block">
                                        <div class="profile-photo-wrapper"
                                            style="width: 150px; height: 150px; margin: 0 auto;">
                                            <img id="profilePhotoPreview"
                                                src="{{ $user->profile_photo ? asset('storage/' . $user->profile_photo) : asset('img/lebron.jpg') }}"
                                                alt="Foto Profil" class="rounded-circle"
                                                style="width: 100%; height: 100%; object-fit: cover;">
                                        </div>
                                        <label for="profile_photo"
                                            class="btn btn-primary position-absolute bottom-0 end-0 rounded-circle p-2"
                                            style="cursor: pointer;">
                                            <i class="bi bi-camera"></i>
                                        </label>
                                    </div>
                                    <input type="file" class="form-control d-none" id="profile_photo"
                                        name="profile_photo" accept="image/*" onchange="previewImage(this)">
                                    <div class="mt-3">
                                        <small class="small-text">
                                            <i class="bi bi-info-circle me-1"></i>
                                            Klik ikon kamera untuk mengubah foto profil<br>
                                            Format yang didukung: JPG, PNG, GIF (Maksimal: 2MB)
                                        </small>
                                    </div>
                                </div>
                            </div>

                            {{-- Data Pribadi --}}
                            <h5 class="section-title">
                                <i class="bi bi-person-badge me-2"></i>Data Pribadi
                            </h5>

                            <div class="row">
                                {{-- Nama Lengkap --}}
                                <div class="col-md-6 mb-4">
                                    <label for="name" class="form-label">
                                        <i class="bi bi-person me-2 text-primary"></i>Nama Lengkap
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ old('name', $user->name) }}"
                                        placeholder="Masukkan nama lengkap" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Email --}}
                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">
                                        <i class="bi bi-envelope me-2 text-primary"></i>Email
                                    </label>
                                    <input type="email"
                                        class="form-control form-control-lg @error('email') is-invalid @enderror"
                                        id="email" name="email" value="{{ old('email', $user->email) }}"
                                        placeholder="Masukkan email" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- NIK --}}
                                <div class="col-md-6 mb-4">
                                    <label for="nik" class="form-label">
                                        <i class="bi bi-card-text me-2 text-primary"></i>NIK (Nomor Induk Kependudukan)
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg @error('nik') is-invalid @enderror"
                                        id="nik" name="nik" value="{{ old('nik', $user->nik) }}"
                                        maxlength="16" pattern="[0-9]{16}" placeholder="16 digit nomor NIK" required>
                                    @error('nik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="small-text">
                                        <i class="bi bi-info-circle me-1"></i>Masukkan 16 digit angka NIK
                                    </small>
                                </div>

                                {{-- Nomor KK --}}
                                <div class="col-md-6 mb-4">
                                    <label for="no_kk" class="form-label">
                                        <i class="bi bi-house me-2 text-primary"></i>Nomor Kartu Keluarga
                                    </label>
                                    <input type="text"
                                        class="form-control form-control-lg @error('no_kk') is-invalid @enderror"
                                        id="no_kk" name="no_kk" value="{{ old('no_kk', $user->no_kk) }}"
                                        maxlength="16" pattern="[0-9]{16}" placeholder="16 digit nomor KK" required>
                                    @error('no_kk')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="small-text">
                                        <i class="bi bi-info-circle me-1"></i>Masukkan 16 digit angka Nomor KK
                                    </small>
                                </div>

                                {{-- Nomor Telepon --}}
                                <div class="col-md-6 mb-4">
                                    <label for="nomor_telepon" class="form-label">
                                        <i class="bi bi-telephone me-2 text-primary"></i>Nomor Telepon
                                    </label>
                                    <input type="tel"
                                        class="form-control form-control-lg @error('nomor_telepon') is-invalid @enderror"
                                        id="nomor_telepon" name="nomor_telepon"
                                        value="{{ old('nomor_telepon', $user->nomor_telepon) }}"
                                        placeholder="Contoh: 08123456789" required>
                                    @error('nomor_telepon')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Role (Read Only) --}}
                                <div class="col-md-6 mb-4">
                                    <label for="role" class="form-label">
                                        <i class="bi bi-shield me-2 text-primary"></i>Role Pengguna
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="role"
                                        value="{{ ucfirst($user->role) }}" readonly
                                        style="background-color: #f8f9fa; color: #6c757d;">
                                    <small class="small-text">
                                        <i class="bi bi-lock me-1"></i>Role tidak dapat diubah
                                    </small>
                                </div>
                            </div>

                            {{-- Data Wilayah --}}
                            <h5 class="section-title mt-5">
                                <i class="bi bi-geo-alt me-2"></i>Data Wilayah
                            </h5>

                            <div class="row">
                                {{-- Provinsi --}}
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('provinsi') is-invalid @enderror"
                                            id="provinsi" name="provinsi" required>
                                            <option value="">-- Pilih Provinsi --</option>
                                        </select>
                                        <label for="provinsi">
                                            <i class="bi bi-map me-2 text-primary"></i>Provinsi
                                        </label>
                                        @error('provinsi')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Kabupaten --}}
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('kabupaten') is-invalid @enderror"
                                            id="kabupaten" name="kabupaten" required>
                                            <option value="">-- Pilih Kabupaten --</option>
                                        </select>
                                        <label for="kabupaten">
                                            <i class="bi bi-building me-2 text-primary"></i>Kabupaten
                                        </label>
                                        @error('kabupaten')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Kecamatan --}}
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('kecamatan') is-invalid @enderror"
                                            id="kecamatan" name="kecamatan" required>
                                            <option value="">-- Pilih Kecamatan --</option>
                                        </select>
                                        <label for="kecamatan">
                                            <i class="bi bi-signpost me-2 text-primary"></i>Kecamatan
                                        </label>
                                        @error('kecamatan')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                {{-- Asal Desa --}}
                                <div class="col-md-6 mb-4">
                                    <div class="form-floating">
                                        <select class="form-select @error('asal_desa_pemohon') is-invalid @enderror"
                                            id="asal_desa_pemohon" name="asal_desa_pemohon" required>
                                            <option value="">-- Pilih Desa --</option>
                                        </select>
                                        <label for="asal_desa_pemohon">
                                            <i class="bi bi-house-door me-2 text-primary"></i>Asal Desa
                                        </label>
                                        @error('asal_desa_pemohon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            {{-- Keamanan --}}
                            <h5 class="section-title mt-5">
                                <i class="bi bi-shield-lock me-2"></i>Keamanan
                            </h5>

                            <div class="row">
                                {{-- Password Baru --}}
                                <div class="col-md-6 mb-4">
                                    <label for="password" class="form-label">
                                        <i class="bi bi-lock me-2 text-primary"></i>Password Baru
                                    </label>
                                    <div class="input-group">
                                        <input type="password"
                                            class="form-control form-control-lg @error('password') is-invalid @enderror"
                                            id="password" name="password"
                                            placeholder="Kosongkan jika tidak ingin mengubah">
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePassword('password')">
                                            <i class="bi bi-eye" id="password-icon"></i>
                                        </button>
                                    </div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="small-text">
                                        <i class="bi bi-info-circle me-1"></i>Minimal 8 karakter (kosongkan jika tidak
                                        ingin mengubah)
                                    </small>
                                </div>

                                {{-- Konfirmasi Password --}}
                                <div class="col-md-6 mb-4">
                                    <label for="password_confirmation" class="form-label">
                                        <i class="bi bi-lock-fill me-2 text-primary"></i>Konfirmasi Password Baru
                                    </label>
                                    <div class="input-group">
                                        <input type="password" class="form-control form-control-lg"
                                            id="password_confirmation" name="password_confirmation"
                                            placeholder="Ulangi password baru">
                                        <button class="btn btn-outline-secondary" type="button"
                                            onclick="togglePassword('password_confirmation')">
                                            <i class="bi bi-eye" id="password_confirmation-icon"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- Tombol Submit --}}
                            <div class="row mt-5">
                                <div class="col-12">
                                    <div class="d-grid gap-3 d-md-flex justify-content-md-end">
                                        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-lg px-4">
                                            <i class="bi bi-arrow-left me-2"></i>Kembali
                                        </a>
                                        <button type="submit" class="btn btn-primary btn-lg px-5">
                                            <i class="bi bi-check-circle me-2"></i>Simpan Perubahan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Preview foto sebelum upload
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profilePhotoPreview').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Toggle visibility password
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');

            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }

        // Validasi NIK dan No KK hanya angka
        document.getElementById('nik').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        document.getElementById('no_kk').addEventListener('input', function(e) {
            this.value = this.value.replace(/[^0-9]/g, '');
        });

        // Auto hide alerts setelah 5 detik
        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>

    {{-- API Wilayah Indonesia --}}
    <script>
        $(document).ready(function() {
            // Data user yang tersimpan dari database
            const userData = {
                provinsi: '{{ old('provinsi', $user->provinsi) }}',
                kabupaten: '{{ old('kabupaten', $user->kabupaten) }}',
                kecamatan: '{{ old('kecamatan', $user->kecamatan) }}',
                asal_desa_pemohon: '{{ old('asal_desa_pemohon', $user->asal_desa_pemohon) }}'
            };

            // Fungsi untuk load provinsi
            function loadProvinsi() {
                $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json", function(data) {
                    $('#provinsi').empty().append('<option value="">-- Pilih Provinsi --</option>');

                    $.each(data, function(i, item) {
                        const option = $('<option>', {
                            value: item.name,
                            text: item.name,
                            'data-id': item.id
                        });

                        // Tandai sebagai selected jika sesuai dengan data user
                        if (item.name === userData.provinsi) {
                            option.prop('selected', true);
                            // Load kabupaten untuk provinsi yang terpilih
                            setTimeout(() => loadKabupaten(item.id), 100);
                        }

                        $('#provinsi').append(option);
                    });
                });
            }

            // Fungsi untuk load kabupaten
            function loadKabupaten(provId) {
                $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/regencies/" + provId + ".json",
                    function(data) {
                        $('#kabupaten').empty().append('<option value="">-- Pilih Kabupaten --</option>');

                        $.each(data, function(i, item) {
                            const option = $('<option>', {
                                value: item.name,
                                text: item.name,
                                'data-id': item.id
                            });

                            // Tandai sebagai selected jika sesuai dengan data user
                            if (item.name === userData.kabupaten) {
                                option.prop('selected', true);
                                // Load kecamatan untuk kabupaten yang terpilih
                                setTimeout(() => loadKecamatan(item.id), 100);
                            }

                            $('#kabupaten').append(option);
                        });
                    });
            }

            // Fungsi untuk load kecamatan
            function loadKecamatan(kabId) {
                $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/districts/" + kabId + ".json", function(
                    data) {
                    $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');

                    $.each(data, function(i, item) {
                        const option = $('<option>', {
                            value: item.name,
                            text: item.name,
                            'data-id': item.id
                        });

                        // Tandai sebagai selected jika sesuai dengan data user
                        if (item.name === userData.kecamatan) {
                            option.prop('selected', true);
                            // Load desa untuk kecamatan yang terpilih
                            setTimeout(() => loadDesa(item.id), 100);
                        }

                        $('#kecamatan').append(option);
                    });
                });
            }

            // Fungsi untuk load desa
            function loadDesa(kecId) {
                $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/villages/" + kecId + ".json", function(
                    data) {
                    $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

                    $.each(data, function(i, item) {
                        const option = $('<option>', {
                            value: item.name,
                            text: item.name
                        });

                        // Tandai sebagai selected jika sesuai dengan data user
                        if (item.name === userData.asal_desa_pemohon) {
                            option.prop('selected', true);
                        }

                        $('#asal_desa_pemohon').append(option);
                    });
                });
            }

            // Event handlers untuk perubahan dropdown
            $('#provinsi').on('change', function() {
                var provId = $(this).find('option:selected').attr('data-id');

                $('#kabupaten').empty().append('<option value="">-- Pilih Kabupaten --</option>');
                $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');
                $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

                if (provId) {
                    loadKabupaten(provId);
                }
            });

            $('#kabupaten').on('change', function() {
                var kabId = $(this).find('option:selected').attr('data-id');

                $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');
                $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kabId) {
                    loadKecamatan(kabId);
                }
            });

            $('#kecamatan').on('change', function() {
                var kecId = $(this).find('option:selected').attr('data-id');

                $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kecId) {
                    loadDesa(kecId);
                }
            });

            // Inisialisasi: Load provinsi saat halaman dimuat
            loadProvinsi();
        });
    </script>
    {{-- End API Wilayah Indonesia --}}
</body>

</html>
