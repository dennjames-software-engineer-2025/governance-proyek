@extends('smart-governance.admin.layouts.admin')

@section('title', 'Preview Pengaduan Desa')

@section('content')
    <div class="container-fluid">
        {{-- <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Preview Pengaduan Desa</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('halaman.index') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('admin.pedas.index') }}">Antrian PEDAS</a></li>
                            <li class="breadcrumb-item active">Preview</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0">
                                <i class="fas fa-eye me-2"></i>Preview Pengaduan Desa
                            </h5>
                            <div>
                                <span
                                    class="badge 
                                @if ($pengaduan->status == 'menunggu') bg-warning
                                @elseif($pengaduan->status == 'diproses') bg-info
                                @elseif($pengaduan->status == 'selesai') bg-success
                                @elseif($pengaduan->status == 'ditolak') bg-danger @endif">
                                    {{ ucfirst($pengaduan->status) }}
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        {{-- Informasi Pengaduan --}}
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <h6 class="text-primary">Informasi Pengaduan</h6>
                                <table class="table table-borderless">
                                    {{-- <tr>
                                        <td width="150"><strong>No. Pengaduan</strong></td>
                                        <td>: {{ $pengaduan->nomor_pengaduan }}</td>
                                    </tr> --}}
                                    <tr>
                                        <td><strong>Tanggal Pengaduan</strong></td>
                                        <td>: {{ $pengaduan->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Status</strong></td>
                                        <td>: {{ ucfirst($pengaduan->status ?? '-') }}</td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6 class="text-primary">Detail Pengaduan</h6>
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="150"><strong>Judul</strong></td>
                                        <td>: {{ $pengaduan->pengaduanDesa->judul_pengaduan ?? '-' }}</td>
                                    </tr>
                                    <tr>
                                        <td><strong>Kategori</strong></td>
                                        <td>: Pengaduan Desa</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <hr>

                        {{-- Data Pemohon --}}
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-user me-2"></i>Data Pemohon
                            </h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="180"><strong>Nama Lengkap</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->nama_lengkap_pemohon ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Jenis Kelamin</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->jenis_kelamin_pemohon ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>NIK</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->nik_pemohon ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>No. Kartu Keluarga</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->no_kk_pemohon ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>No. Telepon</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->no_telepon_pemohon ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                                <div class="col-md-6">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="150"><strong>Kewarganegaraan</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->kewarganegaraan_pemohon ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Provinsi</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->provinsi ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kabupaten</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->kabupaten ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Kecamatan</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->kecamatan ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Asal Desa</strong></td>
                                            <td>: {{ $pengaduan->dataPemohon->asal_desa_pemohon ?? '-' }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- Isi Pengaduan --}}
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-file-alt me-2"></i>Isi Pengaduan
                            </h5>
                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">
                                        {{ $pengaduan->pengaduanDesa->judul_pengaduan ?? 'Tidak ada judul' }}</h6>
                                    <p class="card-text">
                                        {{ $pengaduan->pengaduanDesa->isi_pengaduan ?? 'Tidak ada isi pengaduan' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr>

                        {{-- Dokumen Identitas --}}
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-id-card me-2"></i>Dokumen Identitas
                            </h5>
                            <div class="row">
                                {{-- KTP Pemohon --}}
                                @if ($pengaduan->dataPemohon->ktp_pemohon)
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">KTP Pemohon</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <img src="{{ asset('storage/' . $pengaduan->DataPemohon->ktp_pemohon) }}"
                                                    class="img-fluid rounded" style="max-height: 300px; cursor: pointer;"
                                                    onclick="showImageModal('{{ asset('storage/' . $pengaduan->DataPemohon->ktp_pemohon) }}', 'KTP Pemohon')"
                                                    alt="KTP Pemohon">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Foto Selfie --}}
                                @if (isset($pengaduan->dataPemohon->foto_selfie) && $pengaduan->dataPemohon->foto_selfie)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Foto Selfie</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <img src="{{ asset('storage/' . $pengaduan->dataPemohon->foto_selfie) }}"
                                                    class="img-fluid rounded" style="max-height: 300px; cursor: pointer;"
                                                    onclick="showImageModal('{{ asset('storage/' . $pengaduan->dataPemohon->foto_selfie) }}', 'Foto Selfie')"
                                                    alt="Foto Selfie">
                                            </div>
                                        </div>
                                    </div>
                                @elseif(isset($pengaduan->pengaduanDesa->foto_selfie) && $pengaduan->pengaduanDesa->foto_selfie)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Foto Selfie</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <img src="{{ asset('storage/' . $pengaduan->pengaduanDesa->foto_selfie) }}"
                                                    class="img-fluid rounded" style="max-height: 300px; cursor: pointer;"
                                                    onclick="showImageModal('{{ asset('storage/' . $pengaduan->pengaduanDesa->foto_selfie) }}', 'Foto Selfie')"
                                                    alt="Foto Selfie">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                {{-- End Foto Selfie --}}

                                {{-- Tanda Tangan Digital --}}
                                @if (isset($pengaduan->dataPemohon->tanda_tangan_digital) && $pengaduan->dataPemohon->tanda_tangan_digital)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Tanda Tangan Digital</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <img src="{{ asset('storage/' . $pengaduan->dataPemohon->tanda_tangan_digital) }}"
                                                    class="img-fluid rounded border"
                                                    style="max-height: 200px; cursor: pointer;"
                                                    onclick="showImageModal('{{ asset('storage/' . $pengaduan->dataPemohon->tanda_tangan_digital) }}', 'Tanda Tangan Digital')"
                                                    alt="Tanda Tangan Digital">
                                            </div>
                                        </div>
                                    </div>
                                @elseif(isset($pengaduan->pengaduanDesa->tanda_tangan_digital) && $pengaduan->pengaduanDesa->tanda_tangan_digital)
                                    <div class="col-md-4 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Tanda Tangan Digital</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <img src="{{ $pengaduan->pengaduanDesa->tanda_tangan_digital }}"
                                                    class="img-fluid rounded border"
                                                    style="max-height: 200px; cursor: pointer;"
                                                    onclick="showImageModal('{{ $pengaduan->pengaduanDesa->tanda_tangan_digital }}', 'Tanda Tangan Digital')"
                                                    alt="Tanda Tangan Digital">
                                            </div>
                                        </div>
                                    </div>
                                @endif
                                {{-- End Tanda Tangan Digital --}}

                            </div>
                        </div>

                        <hr>

                        {{-- Dokumen Pengaduan --}}
                        <div class="mb-4">
                            <h5 class="text-primary mb-3">
                                <i class="fas fa-paperclip me-2"></i>Dokumen Pengaduan
                            </h5>
                            <div class="row">
                                {{-- Foto Pengaduan --}}
                                @if ($pengaduan->pengaduanDesa->foto_pengaduan)
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Foto Pengaduan</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <img src="{{ asset('storage/' . $pengaduan->pengaduanDesa->foto_pengaduan) }}"
                                                    class="img-fluid rounded" style="max-height: 300px; cursor: pointer;"
                                                    onclick="showImageModal('{{ asset('storage/' . $pengaduan->pengaduanDesa->foto_pengaduan) }}', 'Foto Pengaduan')"
                                                    alt="Foto Pengaduan">
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Dokumen PDF --}}
                                @if ($pengaduan->pengaduanDesa->dokumen_pengaduan)
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="mb-0">Dokumen Pengaduan</h6>
                                            </div>
                                            <div class="card-body text-center">
                                                <div class="mb-3">
                                                    <i class="fas fa-file-pdf fa-4x text-danger"></i>
                                                </div>
                                                <a href="{{ asset('storage/' . $pengaduan->pengaduanDesa->dokumen_pengaduan) }}"
                                                    target="_blank" class="btn btn-primary">
                                                    <i class="fas fa-download me-2"></i>Unduh Dokumen
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <hr>

                        {{-- Respon Admin --}}
                        @if ($pengaduan->respon_admin)
                            <div class="mb-4">
                                <h5 class="text-primary mb-3">
                                    <i class="fas fa-reply me-2"></i>Respon Admin
                                </h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <p class="mb-2"><strong>Tanggal Respon:</strong>
                                            {{ $pengaduan->updated_at->format('d M Y H:i') }}</p>
                                        <p class="mb-0">{{ $pengaduan->respon_admin }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Action Buttons --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('admin.pedas.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <div>
                                @if ($pengaduan->status !== 'selesai')
                                    <a href="{{ route('admin.pedas.show', $pengaduan->id) }}"
                                        class="btn btn-primary me-2">
                                        <i class="fas fa-reply me-2"></i>Balas Pengaduan
                                    </a>
                                @endif
                                <button type="button" class="btn btn-success" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i>Cetak
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal untuk menampilkan gambar --}}
    <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Preview Gambar</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" class="img-fluid" alt="Preview">
                </div>
            </div>
        </div>
    </div>

    <style>
        @media print {

            .btn,
            .breadcrumb,
            .card-header .badge {
                display: none !important;
            }

            .card {
                border: none !important;
                box-shadow: none !important;
            }

            .page-title-box {
                display: none !important;
            }
        }

        .table-borderless td {
            border: none !important;
            padding: 0.25rem 0.5rem;
        }

        .card img {
            transition: transform 0.2s;
        }

        .card img:hover {
            transform: scale(1.05);
        }
    </style>

    <script>
        function showImageModal(imageSrc, title) {
            document.getElementById('modalImage').src = imageSrc;
            document.getElementById('imageModalLabel').textContent = title;
            var imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
            imageModal.show();
        }
    </script>
@endsection
