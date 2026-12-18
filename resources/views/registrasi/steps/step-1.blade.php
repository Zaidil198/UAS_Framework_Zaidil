<h2>Langkah 1: Identitas & Akun</h2>

<p>
    Email:<br>
    <input type="email" name="email" value="{{ old('email', $data['email'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'email'])
</p>
<p>
    No HP:<br>
    <input type="tel" name="no_hp" value="{{ old('no_hp', $data['no_hp'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'no_hp'])
</p>
<p>
    Password:<br>
    <input type="password" name="password" required>
    @include('registrasi.partials.error', ['field' => 'password'])
</p>
<p>
    Konfirmasi Password:<br>
    <input type="password" name="password_confirmation" required>
</p>
<p>
    Nama Lengkap:<br>
    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $data['nama_lengkap'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'nama_lengkap'])
</p>
<p>
    NIK (16 digit):<br>
    <input type="text" name="nik" maxlength="16" value="{{ old('nik', $data['nik'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'nik'])
</p>
<p>
    Tanggal Lahir:<br>
    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $data['tanggal_lahir'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'tanggal_lahir'])
</p>
<p>
    Jenis Kelamin:<br>
    @php $jk = old('jenis_kelamin', $data['jenis_kelamin'] ?? ''); @endphp
    <label><input type="radio" name="jenis_kelamin" value="L" {{ $jk === 'L' ? 'checked' : '' }}> Laki-laki</label>
    <label><input type="radio" name="jenis_kelamin" value="P" {{ $jk === 'P' ? 'checked' : '' }}> Perempuan</label>
    @include('registrasi.partials.error', ['field' => 'jenis_kelamin'])
</p>
<p>
    Kota:<br>
    <input type="text" name="kota" value="{{ old('kota', $data['kota'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'kota'])
</p>
<p>
    Alamat:<br>
    <textarea name="alamat" rows="3" required>{{ old('alamat', $data['alamat'] ?? '') }}</textarea>
    @include('registrasi.partials.error', ['field' => 'alamat'])
</p>

<button type="submit">Lanjut ke Langkah 2</button>