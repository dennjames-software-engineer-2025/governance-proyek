{{-- views/auth/passwords/reset.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="reset-wrapper">
        <div class="container">
            <div class="reset-container">
                <div class="reset-image">
                    <div class="image-content">
                        <i class="fas fa-key brand-icon"></i>
                        <h1>Reset Password</h1>
                        <p>Masukkan email dan password baru Anda untuk mengatur ulang password akun Smart Governance Anda.
                        </p>
                    </div>
                </div>
                <div class="reset-form">
                    <div class="reset-header">
                        <h2>Ganti Password</h2>
                        <p>Masukkan email dan password baru Anda</p>
                    </div>

                    <form method="POST" action="{{ route('password.reset.update') }}">
                        @csrf

                        <div class="form-floating mb-3">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                            <label for="email">Alamat Email</label>
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-floating mb-3 position-relative">
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="new-password">
                            <label for="password">Password Baru</label>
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

                        <div class="form-floating mb-4 position-relative">
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                                required autocomplete="new-password">
                            <label for="password-confirm">Konfirmasi Password Baru</label>
                            <button type="button" class="password-toggle"
                                onclick="togglePassword('password-confirm', 'toggleIcon2')">
                                <i class="far fa-eye" id="toggleIcon2"></i>
                            </button>
                        </div>

                        <div class="d-grid gap-2 mb-4">
                            <button type="submit" class="btn btn-reset text-white">
                                <i class="fas fa-save me-2"></i> Ubah Password
                            </button>
                        </div>

                        <div class="d-flex justify-content-center">
                            <a class="back-link" href="{{ route('login') }}">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Login
                            </a>
                        </div>
                    </form>

                    <div class="reset-footer">
                        <p>&copy; 2025 Smart Governance. All rights reserved.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .reset-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
            padding: 40px 0;
        }

        .reset-container {
            display: flex;
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            height: 650px;
        }

        .reset-image {
            flex: 1;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow: hidden;
        }

        .reset-image::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            top: -100px;
            right: -100px;
        }

        .reset-image::after {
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

        .reset-form {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .reset-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .reset-header h2 {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 10px;
        }

        .reset-header p {
            color: #6c757d;
            font-size: 0.95rem;
        }

        .form-floating input {
            border-radius: 10px;
            border: 1px solid #ced4da;
            height: 60px;
        }

        .form-floating input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(26, 135, 84, 0.25);
        }

        .btn-reset {
            background-color: var(--primary-color);
            border: none;
            border-radius: 10px;
            padding: 15px;
            font-size: 1rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-reset:hover {
            background-color: var(--primary-dark);
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(26, 135, 84, 0.2);
        }

        .back-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
        }

        .back-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        .reset-footer {
            text-align: center;
            margin-top: 30px;
        }

        .reset-footer p {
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

        @media (max-width: 991px) {
            .reset-container {
                flex-direction: column;
                height: auto;
            }

            .reset-image {
                padding: 30px;
            }

            .reset-form {
                padding: 30px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const toggleIcon = document.getElementById(iconId);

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
@endpush
