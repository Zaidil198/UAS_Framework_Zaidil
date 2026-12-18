<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\PendaftaranBootcampRequest;
use App\Models\Gelombang;
use App\Models\PendaftaranBootcamp;
use App\Models\User;
use App\Services\ImageUploadService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function start()
    {
        if (!session()->has('registrasi.step_1')) {
            return redirect()->route('registrasi.step', 1);
        }
        if (!session()->has('registrasi.step_2')) {
            return redirect()->route('registrasi.step', 2);
        }
        return redirect()->route('registrasi.step', 3);
    }

    public function show(int $step)
    {
        abort_unless(in_array($step, [1, 2, 3], true), 404);

        if ($redirect = $this->cekUrutanStep($step)) {
            return $redirect;
        }

        $completedSteps = [];
        if (session()->has('registrasi.step_1')) $completedSteps[] = 1;
        if (session()->has('registrasi.step_2')) $completedSteps[] = 2;

        return view('registrasi.index', [
            'step'           => $step,
            'data'           => session('registrasi.data', []),
            'gelombang'      => Gelombang::withCount('pendaftaran')->get(),
            'completedSteps' => $completedSteps,
        ]);
    }

    public function store(PendaftaranBootcampRequest $request, int $step, ImageUploadService $imageService)
    {
        abort_unless(in_array($step, [1, 2, 3], true), 404);

        if ($redirect = $this->cekUrutanStep($step)) {
            return $redirect;
        }

        $validated = $request->validated();

        if ($step === 1) {
            $validated['password'] = Crypt::encryptString($validated['password']);
            unset($validated['password_confirmation']);
        }

        if ($step === 1 || $step === 2) {
            session()->put("registrasi.step_{$step}", $validated);
            $gabungan = array_merge(
                session('registrasi.step_1', []),
                session('registrasi.step_2', [])
            );
            session()->put('registrasi.data', $gabungan);

            return redirect()->route('registrasi.step', $step + 1)
                ->with('success', "Langkah {$step} berhasil disimpan.");
        }

        return $this->finalize($request, $validated, $imageService);
    }

    private function finalize(Request $request, array $step3, ImageUploadService $imageService)
    {
        $data = array_merge(session('registrasi.data', []), $step3);

        // Cek ulang email, NIK, dan kuota gelombang
        if (User::where('email', $data['email'])->exists()) {
            return redirect()->route('registrasi.step', 1)->with('error', 'Email sudah terdaftar.');
        }
        if (PendaftaranBootcamp::where('nik', $data['nik'])->exists()) {
            return redirect()->route('registrasi.step', 1)->with('error', 'NIK sudah terdaftar.');
        }

        $gelombang = Gelombang::withCount('pendaftaran')->find($data['gelombang_id']);
        if (!$gelombang || $gelombang->tanggal_tutup->lt(today())) {
            return redirect()->route('registrasi.step', 2)->with('error', 'Gelombang pendaftaran sudah ditutup.');
        }
        if ($gelombang->pendaftaran_count >= $gelombang->kuota) {
            return redirect()->route('registrasi.step', 2)->with('error', 'Kuota gelombang ini sudah penuh.');
        }

        $fotoPath = null;
        $berkasPath = null;

        try {
            $fotoPath = $imageService->store($request->file('foto'), 'pendaftaran', 600);
            $berkasPath = $request->file('berkas')->store('pendaftaran/berkas', 'public');

            $pendaftaran = DB::transaction(function () use ($data, $fotoPath, $berkasPath) {
                $user = User::create([
                    'name'     => $data['nama_lengkap'],
                    'email'    => $data['email'],
                    'password' => Crypt::decryptString($data['password']),
                ]);
                $user->assignRole('mahasiswa');

                $tahun = now()->year;
                $prefix = "REG-{$tahun}-";
                $last = PendaftaranBootcamp::where('nomor_pendaftaran', 'like', $prefix . '%')
                    ->lockForUpdate()
                    ->orderByDesc('nomor_pendaftaran')
                    ->value('nomor_pendaftaran');
                $urut = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;
                $nomor = $prefix . str_pad((string) $urut, 4, '0', STR_PAD_LEFT);

                return PendaftaranBootcamp::create([
                    'user_id'             => $user->id,
                    'nomor_pendaftaran'   => $nomor,
                    'nama_lengkap'        => $data['nama_lengkap'],
                    'nik'                 => $data['nik'],
                    'tanggal_lahir'       => $data['tanggal_lahir'],
                    'jenis_kelamin'       => $data['jenis_kelamin'],
                    'no_hp'               => $data['no_hp'],
                    'kota'                => $data['kota'],
                    'alamat'              => $data['alamat'],
                    'jalur'               => $data['jalur'],
                    'kampus'              => $data['kampus'] ?? null,
                    'nim'                 => $data['nim'] ?? null,
                    'perusahaan'          => $data['perusahaan'] ?? null,
                    'jabatan'             => $data['jabatan'] ?? null,
                    'pendidikan_terakhir' => $data['pendidikan_terakhir'],
                    'asal_institusi'      => $data['asal_institusi'],
                    'program_bootcamp'    => $data['program_bootcamp'],
                    'gelombang_id'        => $data['gelombang_id'],
                    'pengalaman'          => $data['pengalaman'] ?? null,
                    'ukuran_kaos'         => $data['ukuran_kaos'],
                    'sumber_informasi'    => $data['sumber_informasi'],
                    'catatan'             => $data['catatan'] ?? null,
                    'foto'                => $fotoPath,
                    'berkas'              => $berkasPath,
                    'setuju_syarat'       => true,
                    'status'              => PendaftaranBootcamp::STATUS_MENUNGGU,
                ]);
            });
        } catch (\Throwable $e) {
            $imageService->delete($fotoPath);
            if ($berkasPath && Storage::disk('public')->exists($berkasPath)) {
                Storage::disk('public')->delete($berkasPath);
            }
            throw $e;
        }

        session()->forget('registrasi');
        session()->flash('registrasi_sukses', [
            'nomor'     => $pendaftaran->nomor_pendaftaran,
            'nama'      => $pendaftaran->nama_lengkap,
            'email'     => $data['email'],
            'jalur'     => config('bootcamp.jalur')[$pendaftaran->jalur] ?? $pendaftaran->jalur,
            'program'   => $pendaftaran->program_bootcamp,
            'gelombang' => $gelombang->nama,
        ]);

        return redirect()->route('registrasi.sukses');
    }

    public function success()
    {
        $info = session('registrasi_sukses');
        if (!$info) {
            return redirect()->route('registrasi.start');
        }
        return view('registrasi.success', compact('info'));
    }

    public function bukti(Request $request, string $nomor)
    {
        $email = strtolower(trim((string) $request->query('email')));
        $pendaftaran = PendaftaranBootcamp::with(['user', 'gelombang'])
            ->where('nomor_pendaftaran', $nomor)
            ->whereHas('user', fn ($q) => $q->where('email', $email))
            ->firstOrFail();

        return Pdf::loadView('registrasi.bukti-pdf', compact('pendaftaran'))
            ->download("bukti-{$nomor}.pdf");
    }

    private function cekUrutanStep(int $step)
    {
        if ($step >= 2 && !session()->has('registrasi.step_1')) {
            return redirect()->route('registrasi.step', 1)->with('error', 'Selesaikan Langkah 1 terlebih dahulu.');
        }
        if ($step >= 3 && !session()->has('registrasi.step_2')) {
            return redirect()->route('registrasi.step', 2)->with('error', 'Selesaikan Langkah 2 terlebih dahulu.');
        }
        return null;
    }
}