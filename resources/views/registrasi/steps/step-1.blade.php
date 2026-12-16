<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Step 1</title>
</head>
<body>
    <h2>Step 1</h2>
    
    <form action="{{ route('pendaftaran.step1') }}" method="POST" enctype="multipart/form-data">
        @csrf
        Email : <input type="email" name="email" value="{{ old('email') }}" required> <br>

        No HP : <input type="tel" name="no_hp" value="{{ old('no_hp') }}" required> <br>

        Password : <input type="password" name="password" value="{{ old('password') }}" required> <br>

        Password Confirmation : <input type="password" name="password" value="{{ old('password') }}" required> <br>

        Nama Lengkap : <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required> <br>

        NIK : <input type="text" name="nik" value="{{ old('nik') }}" required> <br>
        
        Tanggal Lahir  : <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required> <br>
        
        Jenis Kelamin : <input type="enum" name="jenis_kelamin" value="{{ old('jenis_kelamin') }}" required> <br>

        Kota : <input type="text" name="kota" value="{{ old('kota') }}" required> <br>

        Alamat : <input type="textarea" name="alamat" value="{{ old('alamat') }}" required> <br>

        <button type="submit">Simpan</button>
        <a href="{{ route('auth.login') }}">Kembali</a>
    </form>
</body>
</html>