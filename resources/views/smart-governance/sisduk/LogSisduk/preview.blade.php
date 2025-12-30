<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preview Dokumen Kependudukan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2 class="text-center">Preview Dokumen Kependudukan</h2>

        <table class="table table-bordered mt-4">
            <tr>
                <th>Nama Permohonan</th>
                <td>{{ $log->nama_permohonan }}</td>
            </tr>
            <tr>
                <th>Nama Pemohon</th>
                <td>{{ $log->DataPemohon->nama_lengkap ?? 'Data tidak tersedia' }}</td>
            </tr>
            <tr>
                <th>NIK Pemohon</th>
                <td>{{ $log->DataPemohon->nik ?? '-' }}</td>
            </tr>
            <tr>
                <th>No KK</th>
                <td>{{ $log->DataPemohon->no_kk ?? '-' }}</td>
            </tr>
            <tr>
                <th>Nama Saksi</th>
                <td>{{ $log->DataSaksi->nama_saksi ?? '-' }}</td>
            </tr>
            <tr>
                <th>NIK Saksi</th>
                <td>{{ $log->DataSaksi->nik_saksi ?? '-' }}</td>
            </tr>
            <tr>
                <th>Akta Kelahiran</th>
                <td>{{ $log->AktaKelahiran->nomor_akta ?? '-' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $log->status }}</td>
            </tr>
            <tr>
                <th>Respon</th>
                <td>{{ $log->respon ?? 'Belum ada respon' }}</td>
            </tr>
        </table>

        <a href="{{ route('LogSisduk.show') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
