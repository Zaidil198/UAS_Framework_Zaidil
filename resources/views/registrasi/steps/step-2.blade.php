<h2>Langkah 2: Jalur & Program</h2>

@php $jalurAktif = old('jalur', $data['jalur'] ?? ''); @endphp
<p>
    Jalur Pendaftaran:<br>
    @foreach(config('bootcamp.jalur') as $key => $label)
        <label>
            <input type="radio" name="jalur" value="{{ $key }}" {{ $jalurAktif === $key ? 'checked' : '' }} onchange="toggleJalur()">
            {{ $label }}
        </label>
    @endforeach
    @include('registrasi.partials.error', ['field' => 'jalur'])
</p>

<div id="field-mahasiswa" style="display:none;">
    <p>
        Nama Kampus:<br>
        <input type="text" name="kampus" value="{{ old('kampus', $data['kampus'] ?? '') }}">
        @include('registrasi.partials.error', ['field' => 'kampus'])
    </p>
    <p>
        NIM:<br>
        <input type="text" name="nim" value="{{ old('nim', $data['nim'] ?? '') }}">
        @include('registrasi.partials.error', ['field' => 'nim'])
    </p>
</div>

<div id="field-karyawan" style="display:none;">
    <p>
        Nama Perusahaan:<br>
        <input type="text" name="perusahaan" value="{{ old('perusahaan', $data['perusahaan'] ?? '') }}">
        @include('registrasi.partials.error', ['field' => 'perusahaan'])
    </p>
    <p>
        Jabatan:<br>
        <input type="text" name="jabatan" value="{{ old('jabatan', $data['jabatan'] ?? '') }}">
        @include('registrasi.partials.error', ['field' => 'jabatan'])
    </p>
</div>

<p>
    Pendidikan Terakhir:<br>
    <select name="pendidikan_terakhir" required>
        <option value="">-- Pilih --</option>
        @foreach(config('bootcamp.pendidikan_terakhir') as $pend)
            <option value="{{ $pend }}" {{ old('pendidikan_terakhir', $data['pendidikan_terakhir'] ?? '') === $pend ? 'selected' : '' }}>
                {{ $pend }}
            </option>
        @endforeach
    </select>
    @include('registrasi.partials.error', ['field' => 'pendidikan_terakhir'])
</p>
<p>
    Asal Institusi:<br>
    <input type="text" name="asal_institusi" value="{{ old('asal_institusi', $data['asal_institusi'] ?? '') }}" required>
    @include('registrasi.partials.error', ['field' => 'asal_institusi'])
</p>
<p>
    Program Bootcamp:<br>
    <select name="program_bootcamp" required>
        <option value="">-- Pilih --</option>
        @foreach(config('bootcamp.program_bootcamp') as $prog)
            <option value="{{ $prog }}" {{ old('program_bootcamp', $data['program_bootcamp'] ?? '') === $prog ? 'selected' : '' }}>
                {{ $prog }}
            </option>
        @endforeach
    </select>
    @include('registrasi.partials.error', ['field' => 'program_bootcamp'])
</p>
<p>
    Gelombang:<br>
    <select name="gelombang_id" required>
        <option value="">-- Pilih --</option>
        @foreach($gelombang as $g)
            @php
                $tutup = $g->tanggal_tutup->lt(today());
                $penuh = $g->sisa_kuota <= 0;
            @endphp
            <option value="{{ $g->id }}"
                {{ (string) old('gelombang_id', $data['gelombang_id'] ?? '') === (string) $g->id ? 'selected' : '' }}
                {{ ($tutup || $penuh) ? 'disabled' : '' }}>
                {{ $g->nama }} (Sisa: {{ $g->sisa_kuota }}, Tutup: {{ $g->tanggal_tutup->format('d/m/Y') }})
                {{ $tutup ? '- DITUTUP' : ($penuh ? '- PENUH' : '') }}
            </option>
        @endforeach
    </select>
    @include('registrasi.partials.error', ['field' => 'gelombang_id'])
</p>
<p>
    Pengalaman (opsional):<br>
    <textarea name="pengalaman" rows="3">{{ old('pengalaman', $data['pengalaman'] ?? '') }}</textarea>
    @include('registrasi.partials.error', ['field' => 'pengalaman'])
</p>

<a href="{{ route('registrasi.step', 1) }}">Kembali</a>
<button type="submit">Lanjut ke Langkah 3</button>

<script>
function toggleJalur() {
    const selected = document.querySelector('input[name="jalur"]:checked')?.value;
    document.getElementById('field-mahasiswa').style.display = selected === 'mahasiswa' ? 'block' : 'none';
    document.getElementById('field-karyawan').style.display  = selected === 'karyawan' ? 'block' : 'none';
}
toggleJalur();
</script>