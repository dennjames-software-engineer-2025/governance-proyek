@extends('smart-governance.admin.layouts.admin')

{{-- Ini Kode pedas-detail.blade.php --}}

@section('styles')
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

        .file-preview-container {
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: var(--transition);
            min-height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            cursor: pointer;
            background: linear-gradient(145deg, #ffffff, var(--light-color));
        }

        .file-preview-container:hover {
            border-color: var(--primary-color);
            background: linear-gradient(145deg, var(--primary-light), #ffffff);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .file-preview-container.has-file {
            border-color: var(--primary-color);
            background: linear-gradient(145deg, var(--primary-light), #ffffff);
            box-shadow: var(--shadow);
        }

        .preview-image {
            max-height: 180px;
            max-width: 100%;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transition: var(--transition);
        }

        .preview-image:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .file-info {
            background: linear-gradient(145deg, #ffffff, var(--light-color));
            padding: 15px 20px;
            border-radius: 12px;
            border-left: 4px solid var(--primary-color);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: var(--transition);
        }

        .file-info:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        }

        .remove-file-btn {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            background: #dc3545;
            border: 2px solid #ffffff;
            color: white;
            transition: var(--transition);
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }

        .remove-file-btn:hover {
            background: #c82333;
            transform: scale(1.1);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }

        .btn-primary {
            background: linear-gradient(145deg, var(--primary-color), var(--primary-dark));
            border: none;
            border-radius: 8px;
            padding: 12px 24px;
            font-weight: 600;
            transition: var(--transition);
            box-shadow: 0 4px 12px rgba(26, 135, 84, 0.3);
        }

        .btn-primary:hover {
            background: linear-gradient(145deg, var(--primary-dark), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(26, 135, 84, 0.4);
        }

        .btn-outline-secondary {
            border: 2px solid #6c757d;
            color: #6c757d;
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-outline-secondary:hover {
            background: #6c757d;
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(108, 117, 125, 0.3);
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(145deg, var(--primary-color), var(--primary-dark)) !important;
            border: none;
            padding: 20px 24px;
        }

        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 16px;
            transition: var(--transition);
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(26, 135, 84, 0.15);
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .bg-primary {
            background: var(--primary-color) !important;
        }

        /* Document Preview Modal Styles */
        .document-preview-btn {
            background: linear-gradient(145deg, var(--accent-color), #e0a800);
            border: none;
            border-radius: 6px;
            padding: 8px 12px;
            color: var(--dark-color);
            font-weight: 500;
            font-size: 12px;
            transition: var(--transition);
            margin-top: 8px;
        }

        .document-preview-btn:hover {
            background: linear-gradient(145deg, #e0a800, var(--accent-color));
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(255, 193, 7, 0.3);
            color: var(--dark-color);
        }

        .modal-content {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .modal-header {
            background: linear-gradient(145deg, var(--primary-color), var(--primary-dark));
            color: white;
            border: none;
            border-radius: 16px 16px 0 0;
        }

        .embed-responsive {
            position: relative;
            display: block;
            width: 100%;
            padding: 0;
            overflow: hidden;
        }

        .embed-responsive::before {
            content: "";
            display: block;
            padding-top: 75%;
            /* 4:3 aspect ratio */
        }

        .embed-responsive iframe,
        .embed-responsive object,
        .embed-responsive embed {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            border-radius: 8px;
        }

        .document-info-badge {
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 4px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="mb-1" style="color: var(--dark-color); font-weight: 700;">Respon Pengaduan</h4>
                        <p class="text-muted mb-0">Berikan tanggapan terhadap pengaduan masyarakat</p>
                    </div>
                    <a href="{{ route('admin.pedas.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                </div>

                <!-- Form Card -->
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-reply me-2"></i>Form Respon Admin
                        </h5>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('admin.pedas.respon', $pengaduan->id) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf

                            <!-- Textarea Respon -->
                            <div class="mb-4">
                                <label for="respon" class="form-label fw-bold">
                                    <i class="fas fa-comment-dots text-primary me-2"></i>Respon Admin
                                </label>
                                <textarea name="respon" id="respon" rows="6" class="form-control"
                                    placeholder="Tuliskan respon anda terhadap pengaduan ini..." required></textarea>
                                <div class="form-text">Berikan respon yang jelas dan informatif</div>
                            </div>

                            <div class="row">
                                <!-- Upload Foto -->
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-camera text-primary me-2"></i>Upload Foto Respon (Opsional)
                                        </label>

                                        <div class="file-preview-container" id="foto-container">
                                            <div id="foto-placeholder">
                                                <i class="fas fa-cloud-upload-alt text-muted mb-3"
                                                    style="font-size: 2.5rem; color: var(--primary-color) !important;"></i>
                                                <p class="text-muted mb-2 fw-semibold">Klik untuk upload foto</p>
                                                <small class="text-muted">Format: JPEG, JPG, PNG. Maks 5MB</small>
                                            </div>

                                            <div id="foto-preview" class="d-none">
                                                <div class="position-relative d-inline-block">
                                                    <img id="foto-preview-img" src="" alt="Preview"
                                                        class="preview-image">
                                                    <button type="button" class="btn btn-danger btn-sm remove-file-btn"
                                                        id="remove-foto">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="file" name="foto_respon" id="foto_respon" class="d-none"
                                            accept="image/*">
                                    </div>
                                </div>

                                <!-- Upload Dokumen -->
                                <div class="col-md-6">
                                    <div class="mb-4">
                                        <label class="form-label fw-bold">
                                            <i class="fas fa-file text-primary me-2"></i>Upload Dokumen Respon (Opsional)
                                        </label>

                                        <div class="file-preview-container" id="dokumen-container">
                                            <div id="dokumen-placeholder">
                                                <i class="fas fa-file-upload text-muted mb-3"
                                                    style="font-size: 2.5rem; color: var(--primary-color) !important;"></i>
                                                <p class="text-muted mb-2 fw-semibold">Klik untuk upload dokumen</p>
                                                <small class="text-muted">Format: PDF, DOC, DOCX. Maks 5MB</small>
                                            </div>

                                            <div id="dokumen-preview" class="d-none">
                                                <div class="file-info position-relative">
                                                    <div class="d-flex align-items-center">
                                                        <i class="fas fa-file-alt text-primary me-3"
                                                            style="font-size: 1.5rem;"></i>
                                                        <div class="flex-grow-1">
                                                            <div id="dokumen-name" class="fw-bold mb-1"></div>
                                                            <small id="dokumen-size" class="text-muted"></small>
                                                            <span id="dokumen-type" class="document-info-badge"></span>
                                                        </div>
                                                    </div>
                                                    <div class="mt-2">
                                                        <button type="button" class="btn document-preview-btn me-2"
                                                            id="preview-dokumen">
                                                            <i class="fas fa-eye me-1"></i>Preview
                                                        </button>
                                                    </div>
                                                    <button type="button" class="btn btn-danger btn-sm remove-file-btn"
                                                        id="remove-dokumen">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>

                                        <input type="file" name="dokumen_respon" id="dokumen_respon" class="d-none"
                                            accept=".pdf,.doc,.docx">
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-flex gap-3 justify-content-end pt-4 border-top">
                                <a href="{{ route('admin.pedas.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-arrow-left me-2"></i>Batal
                                </a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-paper-plane me-2"></i>Kirim Respon & Tandai Selesai
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Document Preview Modal -->
    <div class="modal fade" id="documentPreviewModal" tabindex="-1" aria-labelledby="documentPreviewModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="documentPreviewModalLabel">
                        <i class="fas fa-file-alt me-2"></i>Preview Dokumen
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="document-preview-content">
                        <div class="text-center p-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <p class="mt-3 text-muted">Memuat preview dokumen...</p>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let currentDocumentFile = null;

            // Handle foto upload
            const fotoContainer = document.getElementById('foto-container');
            const fotoInput = document.getElementById('foto_respon');
            const fotoPlaceholder = document.getElementById('foto-placeholder');
            const fotoPreview = document.getElementById('foto-preview');
            const fotoPreviewImg = document.getElementById('foto-preview-img');
            const removeFotoBtn = document.getElementById('remove-foto');

            // Click container to trigger file input
            fotoContainer.addEventListener('click', function(e) {
                if (!e.target.closest('.remove-file-btn')) {
                    fotoInput.click();
                }
            });

            // Handle foto file selection
            fotoInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar. Maksimal 5MB.');
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        fotoPreviewImg.src = e.target.result;
                        fotoPlaceholder.classList.add('d-none');
                        fotoPreview.classList.remove('d-none');
                        fotoContainer.classList.add('has-file');
                    }
                    reader.readAsDataURL(file);
                }
            });

            // Remove foto
            removeFotoBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                fotoInput.value = '';
                fotoPlaceholder.classList.remove('d-none');
                fotoPreview.classList.add('d-none');
                fotoContainer.classList.remove('has-file');
            });

            // Handle dokumen upload
            const dokumenContainer = document.getElementById('dokumen-container');
            const dokumenInput = document.getElementById('dokumen_respon');
            const dokumenPlaceholder = document.getElementById('dokumen-placeholder');
            const dokumenPreview = document.getElementById('dokumen-preview');
            const dokumenName = document.getElementById('dokumen-name');
            const dokumenSize = document.getElementById('dokumen-size');
            const dokumenType = document.getElementById('dokumen-type');
            const removeDokumenBtn = document.getElementById('remove-dokumen');
            const previewDokumenBtn = document.getElementById('preview-dokumen');

            // Click container to trigger file input
            dokumenContainer.addEventListener('click', function(e) {
                if (!e.target.closest('.remove-file-btn') && !e.target.closest('.document-preview-btn')) {
                    dokumenInput.click();
                }
            });

            // Handle dokumen file selection
            dokumenInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        alert('Ukuran file terlalu besar. Maksimal 5MB.');
                        this.value = '';
                        return;
                    }

                    // Store current file for preview
                    currentDocumentFile = file;

                    // Format file size
                    const fileSize = (file.size / 1024 / 1024).toFixed(2);

                    // Get file type
                    const fileExtension = file.name.split('.').pop().toUpperCase();

                    dokumenName.textContent = file.name;
                    dokumenSize.textContent = `${fileSize} MB`;
                    dokumenType.textContent = fileExtension;
                    dokumenPlaceholder.classList.add('d-none');
                    dokumenPreview.classList.remove('d-none');
                    dokumenContainer.classList.add('has-file');
                }
            });

            // Remove dokumen
            removeDokumenBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                dokumenInput.value = '';
                currentDocumentFile = null;
                dokumenPlaceholder.classList.remove('d-none');
                dokumenPreview.classList.add('d-none');
                dokumenContainer.classList.remove('has-file');
            });

            // Preview dokumen
            previewDokumenBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (currentDocumentFile) {
                    openDocumentPreview(currentDocumentFile);
                }
            });

            // Function to open document preview modal
            function openDocumentPreview(file) {
                const modal = new bootstrap.Modal(document.getElementById('documentPreviewModal'));
                const previewContent = document.getElementById('document-preview-content');
                const modalTitle = document.getElementById('documentPreviewModalLabel');

                // Update modal title
                modalTitle.innerHTML = `<i class="fas fa-file-alt me-2"></i>Preview: ${file.name}`;

                // Show loading
                previewContent.innerHTML = `
                    <div class="text-center p-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-3 text-muted">Memuat preview dokumen...</p>
                    </div>
                `;

                modal.show();

                // Create file URL
                const fileURL = URL.createObjectURL(file);
                const fileExtension = file.name.split('.').pop().toLowerCase();

                setTimeout(() => {
                    if (fileExtension === 'pdf') {
                        // PDF Preview
                        previewContent.innerHTML = `
                            <div class="embed-responsive">
                                <iframe src="${fileURL}" type="application/pdf" style="height: 600px;">
                                    <p>Browser Anda tidak mendukung preview PDF. 
                                    <a href="${fileURL}" target="_blank">Klik di sini untuk membuka file</a></p>
                                </iframe>
                            </div>
                        `;
                    } else if (fileExtension === 'doc' || fileExtension === 'docx') {
                        // Word Document Preview (using Google Docs Viewer)
                        previewContent.innerHTML = `
                            <div class="alert alert-info m-3">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Preview Dokumen Word</strong><br>
                                Dokumen Word tidak dapat di-preview secara langsung. Berikut informasi file:
                            </div>
                            <div class="p-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-file-word text-primary me-2"></i>
                                            ${file.name}
                                        </h5>
                                        <p class="card-text">
                                            <strong>Ukuran:</strong> ${(file.size / 1024 / 1024).toFixed(2)} MB<br>
                                            <strong>Tipe:</strong> ${fileExtension.toUpperCase()}<br>
                                            <strong>Terakhir Diubah:</strong> ${new Date(file.lastModified).toLocaleString('id-ID')}
                                        </p>
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-triangle me-2"></i>
                                            Untuk melihat isi dokumen Word, silakan download file setelah form disubmit.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                    } else {
                        // Unsupported file type
                        previewContent.innerHTML = `
                            <div class="alert alert-warning m-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Format file tidak didukung untuk preview</strong><br>
                                File akan diupload saat form disubmit.
                            </div>
                            <div class="p-4">
                                <div class="card">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-file text-primary me-2"></i>
                                            ${file.name}
                                        </h5>
                                        <p class="card-text">
                                            <strong>Ukuran:</strong> ${(file.size / 1024 / 1024).toFixed(2)} MB<br>
                                            <strong>Tipe:</strong> ${fileExtension.toUpperCase()}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        `;
                    }
                }, 1000);

                // Clean up URL when modal is hidden
                document.getElementById('documentPreviewModal').addEventListener('hidden.bs.modal', function() {
                    URL.revokeObjectURL(fileURL);
                }, {
                    once: true
                });
            }
        });
    </script>
@endsection
