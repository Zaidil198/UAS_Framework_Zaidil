<h2>Langkah 3: Berkas & Konfirmasi</h2>

<p>
    Ukuran Kaos:<br>
    <select name="ukuran_kaos" required>
        <option value="">-- Pilih --</option>
        @foreach(config('bootcamp.ukuran_kaos') as $uk)
            <option value="{{ $uk }}" {{ old('ukuran_kaos') === $uk ? 'selected' : '' }}>{{ $uk }}</option>
        @endforeach
    </select>
    @include('registrasi.partials.error', ['field' => 'ukuran_kaos'])
</p>
<p>
    Sumber Informasi:<br>
    @foreach(config('bootcamp.sumber_informasi') as $info)
        <label>
            <input type="radio" name="sumber_informasi" value="{{ $info }}" {{ old('sumber_informasi') === $info ? 'checked' : '' }}>
            {{ $info }}
        </label>
    @endforeach
    @include('registrasi.partials.error', ['field' => 'sumber_informasi'])
</p>
<p>
    Catatan (opsional):<br>
    <textarea name="catatan" rows="2">{{ old('catatan') }}</textarea>
    @include('registrasi.partials.error', ['field' => 'catatan'])
</p>
<p>
    Foto Diri (JPG/PNG/WEBP, min 200x200, max 2MB):<br>
    <input type="file" name="foto" accept="image/*" onchange="previewFoto(event)" required><br>
    <img id="foto-preview" width="120" style="display:none;" alt="Preview Foto">
    @include('registrasi.partials.error', ['field' => 'foto'])
</p>
<p>
    Berkas PDF (max 5MB):<br>
    <input type="file" name="berkas" accept="application/pdf" required>
    @include('registrasi.partials.error', ['field' => 'berkas'])
</p>
<p>
    <label>
        <input type="checkbox" name="setuju_syarat" value="1" {{ old('setuju_syarat') ? 'checked' : '' }}>
        Saya menyetujui syarat dan ketentuan bootcamp.
    </label>
    @include('registrasi.partials.error', ['field' => 'setuju_syarat'])
</p>

<a href="{{ route('registrasi.step', 2) }}">Kembali</a>
<button type="submit">Kirim Pendaftaran</button>

<script>
function previewFoto(event) {
    const file = event.target.files[0];
    const img = document.getElementById('foto-preview');
    if (!file) { img.style.display = 'none'; return; }
    const reader = new FileReader();
    reader.onload = e => { img.src = e.target.result; img.style.display = 'block'; };
    reader.readAsDataURL(file);
}
</script>