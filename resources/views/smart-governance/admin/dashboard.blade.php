@extends('smart-governance.admin.layouts.admin')

@section('content')
{{-- Dashboard Content --}}
<div class="mt-4 px-3">
    <div class="row">
        <div class="col-12">
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-body">
                    <h2 class="fw-bold text-primary">Selamat Datang di Dashboard Smart Governance</h2>
                    <p class="text-muted">Kelola dokumen kependudukan dan pengaduan warga desa dengan mudah dan efisien.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistik Smart Governance --}}
    
    {{-- End Statistik Smart Governance --}}

    {{-- Antrian Terbaru --}}
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title">
                            <i class="bi bi-list-check me-2"></i>
                            Antrian SISDUK Terbaru
                        </h5>
                        <a href="{{ route("admin.sisduk.index") }}" class="btn btn-sm btn-primary">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Jenis Dokumen</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Dennis Michael</td>
                                    <td>Akta Kelahiran</td>
                                    <td><span class="badge badge-pending text-dark">Menunggu</span></td>
                                </tr>
                                <tr>
                                    <td>Ratna Dewi</td>
                                    <td>KTP Elektronik</td>
                                    <td><span class="badge badge-approved text-white">Diproses</span></td>
                                </tr>
                                <tr>
                                    <td>Budi Santoso</td>
                                    <td>Akta Perkawinan</td>
                                    <td><span class="badge badge-rejected text-white">Ditolak</span></td>
                                </tr>
                                <tr>
                                    <td>Sri Wahyuni</td>
                                    <td>Kartu Keluarga</td>
                                    <td><span class="badge badge-pending text-dark">Menunggu</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title">
                            <i class="bi bi-chat-left-dots me-2"></i>
                            Pengaduan Terbaru
                        </h5>
                        <a href="{{ route("admin.pedas.index") }}" class="btn btn-sm btn-primary">
                            Lihat Semua
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Aspirasi</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Dennis Michael</td>
                                    <td>Jalan Rusak</td>
                                    <td><span class="badge badge-pending text-dark">Belum Dibalas</span></td>
                                </tr>
                                <tr>
                                    <td>Ahmad Fauzi</td>
                                    <td>Saluran Air</td>
                                    <td><span class="badge badge-approved text-white">Dibalas</span></td>
                                </tr>
                                <tr>
                                    <td>Nur Aini</td>
                                    <td>Lampu Jalan</td>
                                    <td><span class="badge badge-pending text-dark">Belum Dibalas</span></td>
                                </tr>
                                <tr>
                                    <td>Eko Prasetyo</td>
                                    <td>Sampah</td>
                                    <td><span class="badge badge-approved text-white">Dibalas</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Antrian Terbaru --}}

    {{-- Smart Governance --}}
    <div class="row">
        <div class="col-12 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="bi bi-info-circle me-2"></i>
                        Informasi Smart Governance
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="fw-bold text-primary">SISDUK (Sistem Informasi Dokumen Kependudukan)</h5>
                                <p>SISDUK merupakan layanan pengurusan dokumen kependudukan secara online yang memudahkan warga dalam mengajukan permohonan berbagai dokumen seperti:</p>
                                <ul>
                                    <li>Akta Kelahiran</li>
                                    <li>Akta Kematian</li>
                                    <li>Akta Perceraian</li>
                                    <li>Akta Perkawinan</li>
                                    <li>KTP Elektronik</li>
                                    <li>Kartu Keluarga</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h5 class="fw-bold text-primary">PeDas (Pengaduan Desa)</h5>
                                <p>Layanan Pengaduan Desa memungkinkan warga untuk menyampaikan aspirasi, kritik, dan saran terkait:</p>
                                <ul>
                                    <li>Infrastruktur desa</li>
                                    <li>Pelayanan publik</li>
                                    <li>Keamanan lingkungan</li>
                                    <li>Program pembangunan</li>
                                    <li>Masalah sosial kemasyarakatan</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- End Smart Governance --}}

</div>
{{-- End Dashboard Content --}}
@endsection