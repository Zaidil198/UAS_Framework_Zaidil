<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cek Status</title>
    @include('registrasi.partials.style')
</head>
<body>
    <h1>Cek Status Pendaftaran</h1>

    @if(session('error')) <p>ERROR: {{ session('error') }}</p> @endif

    <form action="{{ route('cek-status.cek') }}" method="POST">
        @csrf
        <p>Nomor Pendaftaran: <input type="text" name="nomor_pendaftaran" value="{{ old('nomor_pendaftaran') }}" required></p>
        <p>Email: <input type="email" name="email" value="{{ old('email') }}" required></p>
        <button type="submit">Cek Status</button>
    </form>

    @isset($pendaftaran)
        <hr>
        <h3>Hasil Pencarian</h3>
        <table border="1" cellpadding="6" cellspacing="0">
            <tr><th>Nomor</th><td>{{ $pendaftaran->nomor_pendaftaran }}</td></tr>
            <tr><th>Nama</th><td>{{ $pendaftaran->nama_lengkap }}</td></tr>
            <tr><th>Program</th><td>{{ $pendaftaran->program_bootcamp }}</td></tr>
            <tr><th>Gelombang</th><td>{{ $pendaftaran->gelombang->nama ?? '-' }}</td></tr>
            <tr><th>Status</th><td>{{ $pendaftaran->statusLabel() }}</td></tr>
        </table>
    @endisset
</body>
</html>