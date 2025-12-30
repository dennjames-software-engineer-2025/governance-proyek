{{-- views/auth/register.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="register-wrapper">
        <div class="container">
            <div class="register-container">
                <div class="register-image">
                    <div class="image-content">
                        <i class="fas fa-city brand-icon"></i>
                        <h1>Smart Governance</h1>
                        <p>Bergabunglah dengan platform digital terintegrasi untuk pelayanan publik yang lebih efisien,
                            transparan, dan akuntabel.</p>
                    </div>
                </div>
                <div class="register-form">
                    <div class="register-header">
                        <h2>Daftar Akun</h2>
                        <p>Lengkapi data berikut untuk membuat akun baru</p>
                    </div>

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row">

                            {{-- Nama Lengkap --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="name" type="text"
                                        class="form-control @error('name') is-invalid @enderror" name="name"
                                        value="{{ old('name') }}" required autocomplete="name" autofocus>
                                    <label for="name">Nama Lengkap</label>
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- End Nama Lengkap --}}

                            {{-- Email --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="email" type="email"
                                        class="form-control @error('email') is-invalid @enderror" name="email"
                                        value="{{ old('email') }}" required autocomplete="email">
                                    <label for="email">Alamat Email</label>
                                    @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- End Email --}}
                        </div>

                        <div class="row">

                            {{-- NIK --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="nik" type="number"
                                        class="form-control @error('nik') is-invalid @enderror" name="nik"
                                        value="{{ old('nik') }}" required autocomplete="nik">
                                    <label for="nik">NIK</label>
                                    @error('nik')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- End NIK --}}

                            {{-- No KK --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <input id="no_kk" type="number"
                                        class="form-control @error('no_kk') is-invalid @enderror" name="no_kk"
                                        value="{{ old('no_kk') }}" required autocomplete="no_kk">
                                    <label for="no_kk">No Kartu Keluarga</label>
                                    @error('no_kk')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- End No KK --}}
                        </div>

                        <div class="row">

                            {{-- Provinsi --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select class="form-select @error('provinsi') is-invalid @enderror" id="provinsi"
                                        name="provinsi" required>
                                        <option value=""></option>
                                    </select>
                                    <label for="provinsi">Provinsi</label>
                                    @error('provinsi')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- End Provinsi --}}

                            {{-- Kabupaten --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select class="form-select @error('kabupaten') is-invalid @enderror" id="kabupaten"
                                        name="kabupaten" required>
                                        <option value=""></option>
                                    </select>
                                    <label for="kabupaten">Kabupaten</label>
                                    @error('kabupaten')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Kabupaten --}}
                        </div>

                        <div class="row">

                            {{-- Kecamatan --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select class="form-select @error('kecamatan') is-invalid @enderror" id="kecamatan"
                                        name="kecamatan" required>
                                        <option value=""></option>
                                    </select>
                                    <label for="kecamatan">Kecamatan</label>
                                    @error('kecamatan')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- End Kecamatan --}}

                            {{-- Asal Desa --}}
                            <div class="col-md-6 mb-3">
                                <div class="form-floating">
                                    <select class="form-select @error('asal_desa_pemohon') is-invalid @enderror"
                                        id="asal_desa_pemohon" name="asal_desa_pemohon" required>
                                        <option value=""></option>
                                    </select>
                                    <label for="desa">Asal Desa</label>
                                    @error('asal_desa_pemohon')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            {{-- Asal Desa --}}
                        </div>

                        <div class="mb-3">
                            <div class="form-floating">
                                <select name="jenis_kelamin" id="jenis_kelamin" name="jenis_kelamin" class="form-select"
                                    required
                                    @error('jenis_kelamin')
                                    is-invalid
                                @enderror>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                                <label for="jenis_kelamin">Jenis Kelamin</label>
                                @error('jenis_kelamin')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-floating">
                                <input id="nomor_telepon" type="number"
                                    class="form-control @error('nomor_telepon') is-invalid @enderror" name="nomor_telepon"
                                    value="{{ old('nomor_telepon') }}" required autocomplete="nomor_telepon">
                                <label for="nomor_telepon">No Telepon</label>
                                @error('nomor_telepon')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-floating position-relative">
                                    <input id="password" type="password"
                                        class="form-control @error('password') is-invalid @enderror" name="password"
                                        required autocomplete="new-password">
                                    <label for="password">Password</label>
                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('password', 'toggleIcon1')">
                                        <i class="far fa-eye" id="toggleIcon1"></i>
                                    </button>
                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <div class="form-floating position-relative">
                                    <input id="password-confirm" type="password" class="form-control"
                                        name="password_confirmation" required autocomplete="new-password">
                                    <label for="password-confirm">Konfirmasi Password</label>
                                    <button type="button" class="password-toggle"
                                        onclick="togglePassword('password-confirm', 'toggleIcon2')">
                                        <i class="far fa-eye" id="toggleIcon2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-register text-white">
                                <i class="fas fa-user-plus me-2"></i> Daftar Sekarang
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="login-link">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
                            </p>
                        </div>
                    </form>

                    <div class="register-footer">
                        <p>&copy; 2025 Smart Governance. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    iconColor: '#10B981',
                    title: '<span style="font-weight: 600; font-size: 1.25rem">Berhasil!</span>',
                    html: '<div style="font-size: 1rem; color: #444">{{ session('success') }}</div>',
                    background: '#fff',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    toast: true,
                    position: 'top-end',
                    showClass: {
                        popup: 'animate__animated animate__fadeInRight animate__faster'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutRight animate__faster'
                    },
                    customClass: {
                        popup: 'rounded-lg shadow-md'
                    },
                    padding: '1em'
                });
            });
        </script>
    @endif
@endsection

@push('styles')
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

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
            padding: 40px 0;
        }

        .register-container {
            display: flex;
            max-width: 1200px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            min-height: 700px;
        }

        .register-image {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .register-image::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .register-image::after {
            content: "";
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            bottom: -50px;
            left: -50px;
        }

        .image-content {
            text-align: center;
            color: white;
            position: relative;
            z-index: 2;
        }

        .image-content h1 {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .image-content p {
            font-size: 1.1rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }

        .register-form {
            flex: 1.5;
            padding: 40px;
            display: flex;
            flex-direction: column;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header h2 {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .register-header p {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .form-floating input {
            border-radius: 10px;
            border: 1px solid #ced4da;
            height: 58px;
        }

        .form-floating input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(26, 135, 84, 0.25);
        }

        .btn-register {
            background-color: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 1rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-register:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(26, 135, 84, 0.2);
        }

        .login-link {
            margin-top: 15px;
            color: #6c757d;
        }

        .login-link a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .login-link a:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .register-footer {
            text-align: center;
            margin-top: auto;
            padding-top: 20px;
        }

        .register-footer p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .brand-icon {
            font-size: 4rem;
            margin-bottom: 20px;
            color: white;
        }

        .password-toggle {
            background: none;
            border: none;
            position: absolute;
            top: 50%;
            right: 15px;
            transform: translateY(-50%);
            color: #6c757d;
            cursor: pointer;
            z-index: 5;
        }

        /* Hide number input arrows */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        @media (max-width: 991px) {
            .register-container {
                flex-direction: column;
                height: auto;
            }

            .register-image {
                padding: 30px;
                min-height: 250px;
            }

            .register-form {
                padding: 30px;
            }
        }

        @media (max-width: 767px) {
            .register-header {
                margin-bottom: 20px;
            }

            .register-header h2 {
                font-size: 1.8rem;
            }

            .image-content h1 {
                font-size: 2.2rem;
            }

            .image-content p {
                font-size: 1rem;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        function togglePassword(inputId, toggleIconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(toggleIconId);

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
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
                $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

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
                $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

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

                $('#asal_desa_pemohon').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kecId) {
                    $.getJSON("https://www.emsifa.com/api-wilayah-indonesia/api/villages/" + kecId +
                        ".json",
                        function(data) {
                            $.each(data, function(i, item) {
                                $('#asal_desa_pemohon').append($('<option>', {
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
@endpush
