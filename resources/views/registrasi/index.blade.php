<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Registrasi Bootcamp - Langkah {{ $step }}</title>
    @include('registrasi.partials.style')
</head>

<body>
    <div class="container">
        <h1>Form Registrasi Peserta Bootcamp</h1>

        {{-- LETAKKAN STEPPER DI SINI (tepat di bawah h1) --}}
        <ul class="stepper">
            <li class="{{ $step === 1 ? 'active' : (in_array(1, $completedSteps) ? 'done' : '') }}">1. Identitas & Akun
            </li>
            <li class="{{ $step === 2 ? 'active' : (in_array(2, $completedSteps) ? 'done' : '') }}">2. Jalur & Program
            </li>
            <li class="{{ $step === 3 ? 'active' : '' }}">3. Berkas & Konfirmasi</li>
        </ul>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error">
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="layout">
            <div class="main-card">
                <form action="{{ route('registrasi.store', $step) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @include('registrasi.steps.step-' . $step)
                </form>
            </div>

            <aside class="sidebar">
                <h3>Ringkasan Data</h3>
                <ul>
                    <li>Email: {{ $data['email'] ?? '-' }}</li>
                    <li>Nama: {{ $data['nama_lengkap'] ?? '-' }}</li>
                    <li>Jalur:
                        {{ isset($data['jalur']) ? (config('bootcamp.jalur')[$data['jalur']] ?? $data['jalur']) : '-' }}
                    </li>
                    <li>Program: {{ $data['program_bootcamp'] ?? '-' }}</li>
                    <li>
                        Gelombang:
                        {{ optional($gelombang->firstWhere('id', $data['gelombang_id'] ?? null))->nama ?? '-' }}
                    </li>
                </ul>
                @if(in_array(1, $completedSteps))
                    <a href="{{ route('registrasi.step', 1) }}">Ubah Langkah 1</a>
                @endif
                @if(in_array(2, $completedSteps))
                    | <a href="{{ route('registrasi.step', 2) }}">Ubah Langkah 2</a>
                @endif
            </aside>
        </div>
    </div>
</body>

</html>