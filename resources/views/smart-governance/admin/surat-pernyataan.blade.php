<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Pernyataan SISDUK</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            line-height: 1.6;
            font-size: 12pt;
        }

        .header {
            display: table;
            width: 100%;
            margin-bottom: 30px;
        }

        .header-left {
            display: table-cell;
            vertical-align: middle;
            width: 100px;
        }

        .header-right {
            display: table-cell;
            vertical-align: middle;
            text-align: left;
            padding-left: 20px;
        }

        .logo {
            height: 80px;
            width: auto;
        }

        .header-right h2 {
            margin: 0;
            font-size: 18pt;
            font-weight: bold;
        }

        .header-right h5 {
            margin: 5px 0 0 0;
            font-size: 11pt;
            font-weight: normal;
        }

        hr {
            border-top: 2px solid black;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 5px;
            vertical-align: top;
        }

        .tandatangan {
            margin-top: 50px;
            float: right;
            width: 300px;
            text-align: center;
        }

        .content {
            margin-bottom: 30px;
        }

        .jenis-dokumen {
            text-align: center;
            font-weight: bold;
            margin: 20px 0;
        }

        .alasan-section {
            text-align: center;
            font-weight: bold;
            margin: 20px 0;
        }

        .signature-area {
            height: 120px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px 0;
        }

        .signature-image {
            max-height: 100px;
            max-width: 280px;
            height: auto;
            width: auto;
        }

        .clear-both {
            clear: both;
        }
    </style>
</head>

<body>
    <div class="header">
        <div class="header-left">
            <img src="{{ public_path('img/logotd.png') }}" alt="Tech Desa" class="logo">
        </div>
        <div class="header-right">
            <h2>SURAT PERNYATAAN</h2>
            <h5>Pengajuan Dokumen Kependudukan (SISDUK)</h5>
        </div>
    </div>
    <hr>

    <div class="content">
        <p>Identitas Pemohon:</p>
        <table>
            <tr>
                <td width="200">Nama</td>
                <td width="10">:</td>
                <td>{{ $namaPemohon }}</td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td>{{ $jenisKelamin }}</td>
            </tr>
            <tr>
                <td>NIK</td>
                <td>:</td>
                <td>{{ $nik }}</td>
            </tr>
            <tr>
                <td>No Kartu Keluarga</td>
                <td>:</td>
                <td>{{ $nomorKK }}</td>
            </tr>
            <tr>
                <td>No Telepon</td>
                <td>:</td>
                <td>{{ $nomorTelepon }}</td>
            </tr>
            <tr>
                <td>Kewarganegaraan</td>
                <td>:</td>
                <td>{{ $kewarganegaraan }}</td>
            </tr>
            <tr>
                <td>Provinsi</td>
                <td>:</td>
                <td>{{ $provinsi }}</td>
            </tr>
            <tr>
                <td>Kabupaten</td>
                <td>:</td>
                <td>{{ $kabupaten }}</td>
            </tr>
            <tr>
                <td>Kecamatan</td>
                <td>:</td>
                <td>{{ $kecamatan }}</td>
            </tr>
            <tr>
                <td>Asal Desa</td>
                <td>:</td>
                <td>{{ $asalDesa }}</td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td>:</td>
                <td>{{ $alamat }}</td>
            </tr>
        </table>

        <p style="margin-top: 20px;">Dengan ini menyatakan bahwa pemohon mengajukan permohonan dokumen kependudukan
            dengan jenis:</p>
        <div class="jenis-dokumen">{{ $tipeDokumen }}</div>

        <p style="margin-top: 20px;">Alasan Pengajuan:</p>
        <div class="alasan-section">{{ $alasan }}</div>

        <p>Admin menyatakan bahwa semua informasi yang diberikan adalah benar dan dapat dipertanggungjawabkan. Jika
            dikemudian hari terdapat ketidakbenaran dalam pernyataan ini, Admin berhak memberi sanksi sesuai dengan
            ketentuan yang berlaku.</p>
    </div>

    <div class="tandatangan">
        <p>{{ $asalDesa }}, {{ $tanggalFormatted }}</p>
        <p>Yang membuat pernyataan,</p>

        <div class="signature-area">
            @if (isset($signatureBase64) && $signatureBase64)
                <img src="{{ $signatureBase64 }}" alt="Tanda Tangan" class="signature-image">
            @endif
        </div>

        <p><u>{{ $namaAdmin }}</u></p>
    </div>

    <div class="clear-both"></div>
</body>

</html>
