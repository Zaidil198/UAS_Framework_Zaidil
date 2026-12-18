<!DOCTYPE html>
<html lang="id">
<body>
    <h2>Bukti Pendaftaran Bootcamp</h2>
    <table border="1" cellpadding="6" cellspacing="0" width="100%">
        <tr><th>Nomor Pendaftaran</th><td>{{ $pendaftaran->nomor_pendaftaran }}</td></tr>
        <tr><th>Nama Lengkap</th><td>{{ $pendaftaran->nama_lengkap }}</td></tr>
        <tr><th>Email</th><td>{{ $pendaftaran->user->email }}</td></tr>
        <tr><th>Jalur</th><td>{{ config('bootcamp.jalur')[$pendaftaran->jalur] ?? $pendaftaran->jalur }}</td></tr>
        <tr><th>Program</th><td>{{ $pendaftaran->program_bootcamp }}</td></tr>
        <tr><th>Gelombang</th><td>{{ $pendaftaran->gelombang->nama ?? '-' }}</td></tr>
        <tr><th>Status</th><td>{{ $pendaftaran->statusLabel() }}</td></tr>
    </table>
</body>
</html>