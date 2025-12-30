@extends('smart-governance.admin.layouts.admin')

@section('styles')
    <style>
        .signature-container canvas {
            border: 2px solid #dee2e6 !important;
            border-radius: 8px;
            touch-action: none;
            /* Prevent scrolling on mobile */
        }

        .signature-container canvas:focus {
            outline: none;
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
        }

        /* Ensure canvas is responsive but maintains aspect ratio */
        @media (max-width: 768px) {
            .signature-container canvas {
                height: 200px !important;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-12">
                <div class="card mb-4">

                    {{-- Header --}}
                    <div class="card-header pb-0">
                        <h1>Halaman Surat Pernyataan SISDUK</h1>
                    </div>
                    {{-- End Header --}}

                    <div class="card-body px-0 pt-0 pb-2">
                        <div class="px-4 py-3">
                            <form id="suratPernyataanForm" action="{{ route('admin.super.generate-pdf') }}" method="POST">
                                @csrf

                                {{-- Row 1 --}}
                                <div class="row">
                                    {{-- Nama Pemohon --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="namaPemohon" class="form-label">Nama Pemohon</label>
                                            <input type="text" class="form-control" id="namaPemohon" name="namaPemohon"
                                                required>
                                        </div>
                                    </div>
                                    {{-- End Nama Pemohon --}}

                                    {{-- NIK --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nik" class="form-label">NIK</label>
                                            <input type="text" class="form-control" id="nik" name="nik"
                                                required>
                                        </div>
                                    </div>
                                    {{-- End NIK --}}
                                </div>
                                {{-- End Row 1 --}}

                                {{-- Row 2 --}}
                                <div class="row">
                                    {{-- Jenis Kelamin --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="jenisKelamin" class="form-label">Jenis Kelamin</label>
                                            <select class="form-select" id="jenisKelamin" name="jenisKelamin" required>
                                                <option value="">-- Jenis Kelamin Anda --</option>
                                                <option value="Laki-laki">Laki-laki</option>
                                                <option value="Perempuan">Perempuan</option>
                                            </select>
                                        </div>
                                    </div>
                                    {{-- End Jenis Kelamin --}}

                                    {{-- No KK --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nomorKK" class="form-label">No Kartu Keluarga</label>
                                            <input type="text" class="form-control" id="nomorKK" name="nomorKK"
                                                required>
                                        </div>
                                    </div>
                                    {{-- End No KK --}}
                                </div>
                                {{-- End Row 2 --}}

                                {{-- Row 3 --}}
                                <div class="row">
                                    {{-- No Telepon --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="nomorTelepon" class="form-label">Nomor Telepon</label>
                                            <input type="text" class="form-control" id="nomorTelepon" name="nomorTelepon"
                                                required>
                                        </div>
                                    </div>
                                    {{-- End No Telepon --}}

                                    {{-- Kewarganegaraan --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="kewarganegaraan" class="form-label">kewarganegaraan</label>
                                            <input type="text" class="form-control" id="kewarganegaraan"
                                                name="kewarganegaraan" required>
                                        </div>
                                    </div>
                                    {{-- End Kewarganegaraan --}}
                                </div>
                                {{-- End Row 3 --}}

                                {{-- Row 4 --}}
                                <div class="row">
                                    {{-- Provinsi --}}
                                    <div class="col-md-6">
                                        <label for="provinsi" class="form-label">
                                            <i class="fas fa-home me-2"></i>Provinsi
                                        </label>
                                        <select class="form-control" id="provinsi" name="provinsi">
                                            <option value="">-- Pilih Provinsi --</option>
                                        </select>
                                    </div>
                                    {{-- End Provinsi --}}

                                    {{-- Kabupaten / Kota --}}
                                    <div class="col-md-6">
                                        <label for="kabupaten" class="form-label">
                                            <i class="fas fa-home me-2"></i>Kabupaten / Kota
                                        </label>
                                        <select class="form-control" id="kabupaten" name="kabupaten">
                                            <option value="">-- Pilih Kabupaten --</option>
                                        </select>
                                    </div>
                                    {{-- End Kabupaten / Kota --}}
                                </div>
                                {{-- End Row 4 --}}

                                <br>

                                {{-- Row 5 --}}
                                <div class="row">
                                    {{-- Kecamatan --}}
                                    <div class="col-md-6">
                                        <label for="kecamatan" class="form-label">
                                            <i class="fas fa-home me-2"></i>Kecamatan
                                        </label>
                                        <select class="form-control" id="kecamatan" name="kecamatan">
                                            <option value="">-- Pilih Kecamatan --</option>
                                        </select>
                                    </div>
                                    {{-- End Kecamatan --}}

                                    {{-- Asal Desa --}}
                                    <div class="col-md-6">
                                        <label for="asalDesa" class="form-label">
                                            <i class="fas fa-home me-2"></i>Asal Desa Pemohon
                                        </label>
                                        <select class="form-control" id="asalDesa" name="asalDesa">
                                            <option value="">-- Pilih Desa --</option>
                                        </select>
                                    </div>
                                    {{-- End Asal Desa --}}
                                </div>
                                {{-- End Row 5 --}}

                                <br>

                                {{-- Tipe Dokumen Kependudukan --}}
                                <div class="mb-3">
                                    <label for="tipeDokumen" class="form-label">Tipe Dokumen Kependudukan</label>
                                    <select class="form-select" id="tipeDokumen" name="tipeDokumen" required>
                                        <option value="">-- Pilih Tipe Dokumen --</option>
                                        <option value="Akta Kelahiran">Akta Kelahiran</option>
                                        <option value="Akta Kematian">Akta Kematian</option>
                                        <option value="Akta Perceraian">Akta Perceraian</option>
                                        <option value="Akta Perkawinan">Akta Perkawinan</option>
                                        <option value="Perubahan Akta Kelahiran">Perubahan Akta Kelahiran</option>
                                        <option value="Perubahan Akta Kematian">Perubahan Akta Kematian</option>
                                        <option value="Perubahan Akta Perceraian">Perubahan Akta Perceraian</option>
                                        <option value="Perubahan Akta Perkawinan">Perubahan Akta Perkawinan</option>
                                        <option value="Legalisir">Legalisir</option>
                                        <option value="Keabsahan">Keabsahan</option>
                                        <option value="Pecah Kartu Keluarga">Pecah Kartu Keluarga</option>
                                        <option value="Pengangkatan Anak">Pengangkatan Anak</option>
                                        <option value="Gelar Akademis">Gelar Akademis</option>
                                        <option value="Gelar Bangsawan">Gelar Bangsawan</option>
                                        <option value="Gelar Keagamaan">Gelar Keagamaan</option>
                                        <option value="Pengajuan KTP Elektronik">Pengajuan KTP Elektronik</option>
                                        <option value="Cetak Ulang Dokumen Kependudukan">Cetak Ulang Dokumen Kependudukan
                                        </option>
                                    </select>
                                </div>
                                {{-- End Tipe Dokumen Kependudukan --}}

                                {{-- Alamat --}}
                                <div class="mb-3">
                                    <label for="alamat" class="form-label">Alamat</label>
                                    <textarea class="form-control" id="alamat" name="alamat" rows="3" required></textarea>
                                </div>
                                {{-- End Alamat --}}

                                {{-- Alasan --}}
                                <div class="mb-3">
                                    <label for="alasan" class="form-label">Alasan</label>
                                    <textarea class="form-control" id="alasan" name="alasan" rows="3" required></textarea>
                                </div>
                                {{-- End Alasan --}}

                                <div class="row">

                                    {{-- Tanggal Surat --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tanggalSurat" class="form-label">Tanggal Surat</label>
                                            <input type="date" class="form-control" id="tanggalSurat"
                                                name="tanggalSurat" required>
                                        </div>
                                    </div>
                                    {{-- End Tanggal Surat --}}

                                    {{-- Nama Admin --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="namaAdmin" class="form-label">Nama Admin</label>
                                            <input type="text" class="form-control" id="namaAdmin" name="namaAdmin"
                                                placeholder="Nama yang akan menandatangani" required>
                                        </div>
                                    </div>
                                    {{-- End Nama Admin --}}

                                </div>

                                {{-- Tanda Tangan Digital --}}
                                <div class="mb-4">
                                    <label class="form-label">
                                        <i class="fas fa-signature me-2"></i>Tanda Tangan Digital Admin
                                    </label>
                                    <div class="signature-container border rounded p-3"
                                        style="background-color: #f8f9fa;">
                                        <canvas id="signatureCanvas" width="600" height="200"
                                            class="border rounded w-100"
                                            style="background-color: white; cursor: crosshair; max-width: 100%;"></canvas>
                                        <div class="mt-3 d-flex justify-content-between align-items-center">
                                            <small class="text-muted">
                                                <i class="fas fa-info-circle me-1"></i>
                                                Gunakan mouse atau touch untuk menandatangani di area putih. Tekan lebih
                                                kuat untuk garis yang lebih tebal.
                                            </small>
                                            <button type="button" id="clearSignature"
                                                class="btn btn-outline-secondary btn-sm">
                                                <i class="fas fa-eraser me-2"></i>Hapus Tanda Tangan
                                            </button>
                                        </div>
                                        <input type="hidden" name="tanda_tangan_digital" id="tanda_tangan_digital">
                                    </div>
                                </div>
                                {{-- End Tanda Tangan Digital --}}

                                {{-- Button --}}
                                <div class="d-grid gap-2 d-md-flex justify-content-md-end">

                                    {{-- Btn Preview --}}
                                    <button class="btn btn-primary me-md-2" type="button" id="previewBtn">
                                        <i class="fas fa-eye me-2"></i>Preview
                                    </button>
                                    {{-- End Btn Preview --}}

                                    {{-- Btn PDF --}}
                                    <button class="btn btn-success" type="submit">
                                        <i class="fas fa-download me-2"></i>Download PDF
                                    </button>
                                    {{-- End Btn PDF --}}

                                </div>
                                {{-- End Button --}}

                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Modal Preview --}}
        <div class="modal fade" id="previewModal" tabindex="-1" aria-labelledby="previewModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="previewModalLabel">Preview Surat Pernyataan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body" id="previewContent">
                        <!-- Konten surat akan di-clone dan disisipkan di sini oleh JavaScript -->
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="button" class="btn btn-primary" id="downloadBtnFromPreview">
                            <i class="fas fa-download me-2"></i>Download PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
        {{-- End Modal Preview --}}

    </div>

    {{-- Modal Preview --}}
    <div id="suratTemplate" style="display: none;">
        <div class="surat-pernyataan">

            {{-- Header atas Surat --}}
            <div class="header text-center mb-4">
                <img src="{{ asset('img/logotd.png') }}" alt="Tech Desa" class="logo mb-2" style="height: 80px;">
                <h2 class="mb-0">SURAT PERNYATAAN</h2>
                <h5>Pengajuan Dokumen Kependudukan (SISDUK)</h5>
                <hr style="border-top: 2px solid black; width: 100%;">
            </div>
            {{-- End Header atas Surat --}}

            {{-- Identitas Pemohon --}}
            <div class="content">
                <p>Identitas Pemohon:</p>
                <table class="table table-borderless">
                    {{-- Nama Pemohon --}}
                    <tr>
                        <td width="200">Nama</td>
                        <td width="10">:</td>
                        <td id="preview_namaPemohon"></td>
                    </tr>
                    {{-- End Nama Pemohon --}}

                    {{-- Jenis Kelamin --}}
                    <tr>
                        <td width="200">Jenis Kelamin</td>
                        <td width="10">:</td>
                        <td id="preview_jenisKelamin"></td>
                    </tr>
                    {{-- End Jenis Kelamin --}}

                    {{-- NIK --}}
                    <tr>
                        <td>NIK</td>
                        <td>:</td>
                        <td id="preview_nik"></td>
                    </tr>
                    {{-- End NIK --}}

                    {{-- No KK --}}
                    <tr>
                        <td>No Kartu Keluarga</td>
                        <td>:</td>
                        <td id="preview_nomorKK"></td>
                    </tr>
                    {{-- End No KK --}}

                    {{-- No Telepon --}}
                    <tr>
                        <td>No Telepon</td>
                        <td>:</td>
                        <td id="preview_nomorTelepon"></td>
                    </tr>
                    {{-- End No Telepon --}}

                    {{-- No Kewarganegaraan --}}
                    <tr>
                        <td>Kewarganegaraan</td>
                        <td>:</td>
                        <td id="preview_kewarganegaraan"></td>
                    </tr>
                    {{-- End Kewarganegaraan --}}

                    {{-- Provinsi --}}
                    <tr>
                        <td>Provinsi</td>
                        <td>:</td>
                        <td id="preview_provinsi"></td>
                    </tr>
                    {{-- End Provinsi --}}

                    {{-- Kabupaten --}}
                    <tr>
                        <td>Kabupaten</td>
                        <td>:</td>
                        <td id="preview_kabupaten"></td>
                    </tr>
                    {{-- End Kabupaten --}}

                    {{-- Kecamatan --}}
                    <tr>
                        <td>Kecamatan</td>
                        <td>:</td>
                        <td id="preview_kecamatan"></td>
                    </tr>
                    {{-- End Kecamatan --}}

                    {{-- Asal Desa --}}
                    <tr>
                        <td>Asal Desa</td>
                        <td>:</td>
                        <td id="preview_asalDesa"></td>
                    </tr>
                    {{-- End Asal Desa --}}

                    {{-- Alamat --}}
                    <tr>
                        <td>Alamat</td>
                        <td>:</td>
                        <td id="preview_alamat"></td>
                    </tr>
                    {{-- End Alamat --}}
                </table>

                <p class="mt-4">Dengan ini menyatakan bahwa Pemohon mengajukan permohonan dokumen kependudukan dengan
                    jenis:
                </p>
                <p class="text-center fw-bold" id="preview_tipeDokumen"></p>

                <p class="mt-4">Alasan Pengajuan</p>
                <p class="text-center fw-bold" id="preview_alasan"></p>

                <p class="mt-4">Admin menyatakan bahwa semua informasi yang diberikan adalah benar dan dapat
                    dipertanggungjawabkan. Jika dikemudian hari terdapat ketidakbenaran dalam pernyataan ini, Admin berhak
                    memberi sanksi sesuai dengan ketentuan yang berlaku.</p>

                <div class="row mt-5">
                    <div class="col-6"></div>
                    <div class="col-6 text-center">
                        <p id="preview_tanggalTempat"></p>
                        <p>Yang membuat pernyataan,</p>
                        <div id="preview_signature"
                            style="height: 120px; display: flex; align-items: center; justify-content: center; margin: 20px 0;">
                            <!-- Signature will be inserted here -->
                        </div>
                        <p class="fw-bold"><u id="preview_tandaTangan"></u></p>
                    </div>
                </div>
            </div>
            {{-- End Identitas Pemohon --}}
        </div>
    </div>
@endsection

@section('scripts')
    <!-- Include Signature Pad Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/signature_pad/1.5.3/signature_pad.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize signature pad
            const canvas = document.getElementById('signatureCanvas');
            let signaturePad;

            if (canvas) {
                signaturePad = new SignaturePad(canvas, {
                    backgroundColor: 'rgba(255, 255, 255, 1)',
                    penColor: 'rgb(0, 0, 0)',
                    minWidth: 2,
                    maxWidth: 4,
                    throttle: 16,
                    minDistance: 5,
                    velocityFilterWeight: 0.7,
                    dotSize: function() {
                        return (this.minWidth + this.maxWidth) / 2;
                    }
                });

                // Clear signature button
                document.getElementById('clearSignature').addEventListener('click', function() {
                    signaturePad.clear();
                });

                // Resize canvas function with proper scaling
                function resizeCanvas() {
                    const ratio = Math.max(window.devicePixelRatio || 1, 1);
                    const rect = canvas.getBoundingClientRect();

                    canvas.width = rect.width * ratio;
                    canvas.height = rect.height * ratio;

                    canvas.style.width = rect.width + 'px';
                    canvas.style.height = rect.height + 'px';

                    const ctx = canvas.getContext("2d");
                    ctx.scale(ratio, ratio);

                    signaturePad.clear();
                }

                setTimeout(resizeCanvas, 100);
                window.addEventListener("resize", resizeCanvas);
            }

            // Preview and download functionality
            const previewBtn = document.getElementById('previewBtn');
            const downloadBtnFromPreview = document.getElementById('downloadBtnFromPreview');
            const form = document.getElementById('suratPernyataanForm');

            // Format date function
            function formatTanggal(tanggal) {
                const options = {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                const date = new Date(tanggal);
                return date.toLocaleDateString('id-ID', options);
            }

            // Preview button event
            previewBtn.addEventListener('click', function() {
                // Get form values - FIXED: Mengambil semua field yang diperlukan
                const namaPemohon = document.getElementById('namaPemohon').value;
                const tipeDokumen = document.getElementById('tipeDokumen').value;
                const asalDesa = document.getElementById('asalDesa').value;
                const alamat = document.getElementById('alamat').value;
                const nik = document.getElementById('nik').value;
                const tanggalSurat = document.getElementById('tanggalSurat').value;
                const namaAdmin = document.getElementById('namaAdmin').value;
                const jenisKelamin = document.getElementById('jenisKelamin').value;
                const alasan = document.getElementById('alasan').value;
                const nomorKK = document.getElementById('nomorKK').value;
                const nomorTelepon = document.getElementById('nomorTelepon').value;
                const kewarganegaraan = document.getElementById('kewarganegaraan').value;

                // FIXED: Menggunakan text dari selected option, bukan value
                const provinsi = document.getElementById('provinsi').selectedOptions[0]?.text || '';
                const kabupaten = document.getElementById('kabupaten').selectedOptions[0]?.text || '';
                const kecamatan = document.getElementById('kecamatan').selectedOptions[0]?.text || '';

                // Simple validation - FIXED: Validasi semua field yang diperlukan
                if (!namaPemohon || !tipeDokumen || !asalDesa || !alamat || !nik ||
                    !tanggalSurat || !namaAdmin || !jenisKelamin || !alasan ||
                    !nomorKK || !nomorTelepon || !kewarganegaraan || !provinsi ||
                    !kabupaten || !kecamatan) {
                    alert('Mohon lengkapi semua field terlebih dahulu!');
                    return;
                }

                if (signaturePad.isEmpty()) {
                    alert('Mohon lengkapi tanda tangan digital terlebih dahulu!');
                    return;
                }

                // Get preview content
                const previewContent = document.getElementById('previewContent');
                previewContent.innerHTML = '';

                // Clone template
                const templateSurat = document.getElementById('suratTemplate').firstElementChild.cloneNode(
                    true);
                previewContent.appendChild(templateSurat);

                // FIXED: Fill ALL preview data sesuai dengan field yang ada
                previewContent.querySelector('#preview_namaPemohon').textContent = namaPemohon;
                previewContent.querySelector('#preview_jenisKelamin').textContent = jenisKelamin;
                previewContent.querySelector('#preview_nik').textContent = nik;
                previewContent.querySelector('#preview_nomorKK').textContent = nomorKK;
                previewContent.querySelector('#preview_nomorTelepon').textContent = nomorTelepon;
                previewContent.querySelector('#preview_kewarganegaraan').textContent = kewarganegaraan;
                previewContent.querySelector('#preview_provinsi').textContent = provinsi;
                previewContent.querySelector('#preview_kabupaten').textContent = kabupaten;
                previewContent.querySelector('#preview_kecamatan').textContent = kecamatan;
                previewContent.querySelector('#preview_asalDesa').textContent = asalDesa;
                previewContent.querySelector('#preview_alamat').textContent = alamat;
                previewContent.querySelector('#preview_tipeDokumen').textContent = tipeDokumen;
                previewContent.querySelector('#preview_alasan').textContent = alasan;
                previewContent.querySelector('#preview_tanggalTempat').textContent =
                    `${asalDesa}, ${formatTanggal(tanggalSurat)}`;
                previewContent.querySelector('#preview_tandaTangan').textContent = namaAdmin;

                // Add signature to preview
                const signaturePreview = previewContent.querySelector('#preview_signature');
                const signatureImg = document.createElement('img');
                signatureImg.src = signaturePad.toDataURL('image/png', 1.0);
                signatureImg.style.height = '120px';
                signatureImg.style.maxWidth = '300px';
                signatureImg.style.objectFit = 'contain';
                signaturePreview.appendChild(signatureImg);

                // Show modal
                const previewModal = new bootstrap.Modal(document.getElementById('previewModal'));
                previewModal.show();
            });

            // Form submission
            form.addEventListener('submit', function(e) {
                if (signaturePad.isEmpty()) {
                    e.preventDefault();
                    alert('Harap lengkapi tanda tangan digital terlebih dahulu!');
                    return false;
                }

                const signatureData = signaturePad.toDataURL('image/png', 1.0);
                document.getElementById('tanda_tangan_digital').value = signatureData;
            });

            // Download from preview
            downloadBtnFromPreview.addEventListener('click', function() {
                if (signaturePad.isEmpty()) {
                    alert('Harap lengkapi tanda tangan digital terlebih dahulu!');
                    return;
                }

                const signatureData = signaturePad.toDataURL('image/png', 1.0);
                document.getElementById('tanda_tangan_digital').value = signatureData;
                form.submit();
            });
        });
    </script>

    {{-- API Wilayah Indonesia - FIXED VERSION --}}
    <script>
        $(document).ready(function() {
            // Function untuk debug log
            function debugLog(message, data = null) {
                console.log('🔧 API Debug:', message, data);
            }

            // Ambil data provinsi
            debugLog('Memuat data provinsi...');
            $.ajax({
                url: "https://www.emsifa.com/api-wilayah-indonesia/api/provinces.json",
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    debugLog('Data provinsi berhasil dimuat', data.length + ' provinsi');
                    $.each(data, function(i, item) {
                        $('#provinsi').append($('<option>', {
                            value: item.name,
                            text: item.name,
                            'data-id': item.id
                        }));
                    });
                },
                error: function(xhr, status, error) {
                    console.error('❌ Error memuat provinsi:', error);
                    alert('Gagal memuat data provinsi. Periksa koneksi internet.');
                }
            });

            // Saat provinsi berubah
            $('#provinsi').on('change', function() {
                var provId = $(this).find('option:selected').attr('data-id');
                var provName = $(this).val();

                debugLog('Provinsi dipilih: ' + provName + ' (ID: ' + provId + ')');

                // Reset dropdown
                $('#kabupaten').empty().append('<option value="">-- Pilih Kabupaten --</option>');
                $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');
                $('#asalDesa').empty().append('<option value="">-- Pilih Desa --</option>');

                if (provId) {
                    $.ajax({
                        url: "https://www.emsifa.com/api-wilayah-indonesia/api/regencies/" +
                            provId + ".json",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            debugLog('Data kabupaten dimuat', data.length + ' kabupaten');
                            $.each(data, function(i, item) {
                                $('#kabupaten').append($('<option>', {
                                    value: item.name,
                                    text: item.name,
                                    'data-id': item.id
                                }));
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('❌ Error memuat kabupaten:', error);
                        }
                    });
                }
            });

            // Saat kabupaten berubah
            $('#kabupaten').on('change', function() {
                var kabId = $(this).find('option:selected').attr('data-id');
                var kabName = $(this).val();

                debugLog('Kabupaten dipilih: ' + kabName + ' (ID: ' + kabId + ')');

                // Reset dropdown
                $('#kecamatan').empty().append('<option value="">-- Pilih Kecamatan --</option>');
                $('#asalDesa').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kabId) {
                    $.ajax({
                        url: "https://www.emsifa.com/api-wilayah-indonesia/api/districts/" + kabId +
                            ".json",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            debugLog('Data kecamatan dimuat', data.length + ' kecamatan');
                            $.each(data, function(i, item) {
                                $('#kecamatan').append($('<option>', {
                                    value: item.name,
                                    text: item.name,
                                    'data-id': item.id
                                }));
                            });
                        },
                        error: function(xhr, status, error) {
                            console.error('❌ Error memuat kecamatan:', error);
                        }
                    });
                }
            });

            // 🔥 FIXED: Saat kecamatan berubah - gunakan selector yang benar
            $('#kecamatan').on('change', function() {
                var kecId = $(this).find('option:selected').attr('data-id');
                var kecName = $(this).val();

                debugLog('Kecamatan dipilih: ' + kecName + ' (ID: ' + kecId + ')');

                // 🔥 FIXED: Gunakan #asalDesa sesuai dengan ID di HTML
                $('#asalDesa').empty().append('<option value="">-- Pilih Desa --</option>');

                if (kecId) {
                    debugLog('Memuat desa untuk kecamatan ID: ' + kecId);

                    $.ajax({
                        url: "https://www.emsifa.com/api-wilayah-indonesia/api/villages/" + kecId +
                            ".json",
                        type: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            debugLog('✅ Data desa berhasil dimuat', data.length + ' desa');

                            if (data && data.length > 0) {
                                $.each(data, function(i, item) {
                                    $('#asalDesa').append($('<option>', {
                                        value: item.name,
                                        text: item.name,
                                        'data-id': item.id
                                    }));
                                });
                            } else {
                                debugLog('⚠️ Tidak ada data desa ditemukan');
                                $('#asalDesa').append(
                                    '<option value="">-- Tidak ada desa --</option>');
                            }
                        },
                        error: function(xhr, status, error) {
                            console.error('❌ Error memuat desa:', error, xhr.responseText);
                            alert('Gagal memuat data desa. Silakan coba lagi.');
                        }
                    });
                } else {
                    debugLog('⚠️ ID kecamatan kosong');
                }
            });
        });
    </script>
    {{-- End API Wilayah Indonesia --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
@endsection
