<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Berhasil</title>
    @include('registrasi.partials.style')
</head>

<body>
    <div class="container">
        <div class="main-card">
            <h1>Pendaftaran Berhasil</h1>
            <div class="alert alert-success">
                Terima kasih! Pendaftaran Anda telah diterima dan sedang menunggu verifikasi.
            </div>

            <table>
                <tr>
                    <th>Nomor Pendaftaran</th>
                    <td><strong>{{ $info['nomor'] }}</strong></td>
                </tr>
                <tr>
                    <th>Nama Lengkap</th>
                    <td>{{ $info['nama'] }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $info['email'] }}</td>
                </tr>
                <tr>
                    <th>Jalur</th>
                    <td>{{ $info['jalur'] }}</td>
                </tr>
                <tr>
                    <th>Program</th>
                    <td>{{ $info['program'] }}</td>
                </tr>
                <tr>
                    <th>Gelombang</th>
                    <td>{{ $info['gelombang'] }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>Menunggu verifikasi</td>
                </tr>
            </table>

            <p class="no-print">
                <button type="button" onclick="window.print()">Cetak Kartu</button>
                <a class="btn btn-secondary"
                    href="{{ route('registrasi.bukti', ['nomor' => $info['nomor'], 'email' => $info['email']]) }}">Unduh
                    Bukti PDF</a>
                <a class="btn btn-secondary" href="{{ route('cek-status.index') }}">Cek Status Pendaftaran</a>
            </p>
        </div>
    </div>
</body>

</html>