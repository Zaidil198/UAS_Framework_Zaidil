<?php

namespace App\Http\Controllers;

use App\Http\Requests\PendaftaranBootcampRequest;
use App\Models\Gelombang;
use App\Models\PendaftaranBootcamp;
use App\Models\User;
use App\Services\ImageUploadService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function __construct(
        private readonly ImageUploadService $imageUploadService
    ) {
    }

    public function start(): RedirectResponse
    {
        $missingStep = $this->firstIncompleteStep();

        if ($missingStep !== null) {
            return redirect()->route('registrasi.step', ['step' => $missingStep]);
        }

        return redirect()->route('registrasi.step', ['step' => 3]);
    }

    public function show(int $step): View|RedirectResponse
    {
        abort_if(! in_array($step, [1, 2, 3], true), 404);

        if ($step > 1) {
            $missingStep = $this->firstIncompleteStepUpTo($step - 1);
            if ($missingStep !== null) {
                return redirect()
                    ->route('registrasi.step', ['step' => $missingStep])
                    ->with('error', "Selesaikan Langkah {$missingStep} terlebih dahulu sebelum melanjutkan.");
            }
        }

        $stepData = session("registrasi.step_{$step}", []);
        $gelombang = Gelombang::withCount('pendaftaran')->orderBy('id')->get();
        $completedSteps = $this->completedSteps();

        return view('registrasi.index', [
            'step' => $step,
            'data' => $stepData,
            'gelombang' => $gelombang,
            'completedSteps' => $completedSteps,
        ]);
    }

    public function store(PendaftaranBootcampRequest $request, int $step): RedirectResponse
    {
        abort_if(! in_array($step, [1, 2, 3], true), 404);

        if ($step > 1) {
            $missingStep = $this->firstIncompleteStepUpTo($step - 1);
            if ($missingStep !== null) {
                return redirect()
                    ->route('registrasi.step', ['step' => $missingStep])
                    ->with('error', "Selesaikan Langkah {$missingStep} terlebih dahulu sebelum melanjutkan.");
            }
        }

        $validated = $request->validated();

        if ($step === 1) {
            $payload = $validated;
            $payload['password_encrypted'] = Crypt::encryptString($validated['password']);
            unset($payload['password'], $payload['password_confirmation']);

            session()->put('registrasi.step_1', $payload);
            $this->syncCombinedSessionData();

            return redirect()
                ->route('registrasi.step', ['step' => 2])
                ->with('success', 'Data Langkah 1 berhasil disimpan.');
        }

        if ($step === 2) {
            session()->put('registrasi.step_2', $validated);
            $this->syncCombinedSessionData();

            return redirect()
                ->route('registrasi.step', ['step' => 3])
                ->with('success', 'Data Langkah 2 berhasil disimpan.');
        }

        return $this->finalize($request, $validated);
    }

    private function finalize(PendaftaranBootcampRequest $request, array $step3Data): RedirectResponse
    {
        $step1 = session('registrasi.step_1');
        $step2 = session('registrasi.step_2');

        if (empty($step1) || empty($step2)) {
            $missing = empty($step1) ? 1 : 2;
            return redirect()
                ->route('registrasi.step', ['step' => $missing])
                ->with('error', 'Data pendaftaran sebelumnya tidak lengkap. Silakan lengkapi kembali.');
        }

        $email = strtolower(trim((string) $step1['email']));
        $nik = (string) $step1['nik'];

        if (User::where('email', $email)->exists()) {
            return redirect()
                ->route('registrasi.step', ['step' => 1])
                ->withInput($step1)
                ->with('error', 'Email sudah terdaftar.');
        }

        if (PendaftaranBootcamp::where('nik', $nik)->exists()) {
            return redirect()
                ->route('registrasi.step', ['step' => 1])
                ->withInput($step1)
                ->with('error', 'NIK sudah terdaftar.');
        }

        $gelombang = Gelombang::withCount('pendaftaran')->find($step2['gelombang_id'] ?? null);
        if (! $gelombang || $gelombang->tanggal_tutup->lt(now()->startOfDay()) || $gelombang->pendaftaran_count >= $gelombang->kuota) {
            return redirect()
                ->route('registrasi.step', ['step' => 2])
                ->with('error', 'Gelombang tidak tersedia, sudah ditutup, atau kuotanya sudah penuh.');
        }

        $uploadedFotoPath = null;
        $uploadedBerkasPath = null;

        try {
            $uploadedFotoPath = $this->imageUploadService->store($request->file('foto'), 'pendaftaran', 600);
            $uploadedBerkasPath = $request->file('berkas')->store('pendaftaran/berkas', 'public');

            $plainPassword = Crypt::decryptString($step1['password_encrypted']);

            $pendaftaran = DB::transaction(function () use (
                $step1,
                $step2,
                $step3Data,
                $email,
                $nik,
                $plainPassword,
                $uploadedFotoPath,
                $uploadedBerkasPath
            ): PendaftaranBootcamp {
                $lockedGelombang = Gelombang::whereKey($step2['gelombang_id'])
                    ->lockForUpdate()
                    ->first();

                $terpakai = PendaftaranBootcamp::where('gelombang_id', $lockedGelombang->id)
                    ->lockForUpdate()
                    ->count();

                if (! $lockedGelombang || $lockedGelombang->tanggal_tutup->lt(now()->startOfDay()) || $terpakai >= $lockedGelombang->kuota) {
                    throw new \RuntimeException('Kuota gelombang sudah penuh atau pendaftaran gelombang telah ditutup.');
                }

                $user = User::create([
                    'name' => $step1['nama_lengkap'],
                    'email' => $email,
                    'password' => $plainPassword,
                ]);
                $user->assignRole('mahasiswa');

                $nomorPendaftaran = $this->generateNomorPendaftaran();

                return PendaftaranBootcamp::create([
                    'user_id' => $user->id,
                    'nomor_pendaftaran' => $nomorPendaftaran,
                    'nama_lengkap' => $step1['nama_lengkap'],
                    'nik' => $nik,
                    'tanggal_lahir' => $step1['tanggal_lahir'],
                    'jenis_kelamin' => $step1['jenis_kelamin'],
                    'no_hp' => $step1['no_hp'],
                    'kota' => $step1['kota'],
                    'alamat' => $step1['alamat'],
                    'jalur' => $step2['jalur'],
                    'kampus' => $step2['jalur'] === 'mahasiswa' ? ($step2['kampus'] ?? null) : null,
                    'nim' => $step2['jalur'] === 'mahasiswa' ? ($step2['nim'] ?? null) : null,
                    'perusahaan' => $step2['jalur'] === 'karyawan' ? ($step2['perusahaan'] ?? null) : null,
                    'jabatan' => $step2['jalur'] === 'karyawan' ? ($step2['jabatan'] ?? null) : null,
                    'pendidikan_terakhir' => $step2['pendidikan_terakhir'],
                    'asal_institusi' => $step2['asal_institusi'],
                    'program_bootcamp' => $step2['program_bootcamp'],
                    'gelombang_id' => $lockedGelombang->id,
                    'pengalaman' => $step2['pengalaman'] ?? null,
                    'ukuran_kaos' => $step3Data['ukuran_kaos'],
                    'sumber_informasi' => $step3Data['sumber_informasi'],
                    'catatan' => $step3Data['catatan'] ?? null,
                    'foto' => $uploadedFotoPath,
                    'berkas' => $uploadedBerkasPath,
                    'setuju_syarat' => true,
                    'status' => PendaftaranBootcamp::STATUS_MENUNGGU,
                ]);
            });
        } catch (Throwable $e) {
            $this->imageUploadService->delete($uploadedFotoPath);
            if (! empty($uploadedBerkasPath) && Storage::disk('public')->exists($uploadedBerkasPath)) {
                Storage::disk('public')->delete($uploadedBerkasPath);
            }

            if ($e instanceof \RuntimeException) {
                return redirect()
                    ->route('registrasi.step', ['step' => 2])
                    ->with('error', $e->getMessage());
            }

            throw $e;
        }

        $namaGelombang = $gelombang->nama;
        $labelJalur = config('bootcamp.jalur')[$pendaftaran->jalur] ?? $pendaftaran->jalur;

        session()->forget('registrasi');

        session()->flash('registrasi_sukses', [
            'nomor' => $pendaftaran->nomor_pendaftaran,
            'nama' => $pendaftaran->nama_lengkap,
            'email' => $email,
            'jalur' => $labelJalur,
            'program' => $pendaftaran->program_bootcamp,
            'gelombang' => $namaGelombang,
        ]);

        return redirect()->route('registrasi.sukses');
    }

    public function success(): View|RedirectResponse
    {
        if (! session()->has('registrasi_sukses')) {
            return redirect()->route('registrasi.start');
        }

        return view('registrasi.success');
    }

    public function bukti(Request $request, string $nomor)
    {
        $emailQuery = strtolower(trim((string) $request->query('email', '')));
        abort_if($emailQuery === '', 404);

        $pendaftaran = PendaftaranBootcamp::with(['user', 'gelombang'])
            ->where('nomor_pendaftaran', $nomor)
            ->whereHas('user', function ($query) use ($emailQuery): void {
                $query->where('email', $emailQuery);
            })
            ->first();

        abort_if(! $pendaftaran, 404);

        $pdf = Pdf::loadView('registrasi.bukti-pdf', [
            'pendaftaran' => $pendaftaran,
        ]);

        return $pdf->download('bukti-' . $pendaftaran->nomor_pendaftaran . '.pdf');
    }

    private function generateNomorPendaftaran(): string
    {
        $year = now()->format('Y');
        $prefix = "REG-{$year}-";

        $lastRecord = PendaftaranBootcamp::where('nomor_pendaftaran', 'like', $prefix . '%')
            ->orderBy('nomor_pendaftaran', 'desc')
            ->lockForUpdate()
            ->first();

        $nextNumber = 1;
        if ($lastRecord) {
            $lastSequence = (int) substr($lastRecord->nomor_pendaftaran, strlen($prefix));
            $nextNumber = $lastSequence + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    private function syncCombinedSessionData(): void
    {
        $step1 = session('registrasi.step_1', []);
        $step2 = session('registrasi.step_2', []);
        session()->put('registrasi.data', array_merge($step1, $step2));
    }

    private function firstIncompleteStep(): ?int
    {
        if (empty(session('registrasi.step_1'))) {
            return 1;
        }

        if (empty(session('registrasi.step_2'))) {
            return 2;
        }

        return null;
    }

    private function firstIncompleteStepUpTo(int $maxStep): ?int
    {
        for ($i = 1; $i <= $maxStep; $i++) {
            if (empty(session("registrasi.step_{$i}"))) {
                return $i;
            }
        }

        return null;
    }

    private function completedSteps(): array
    {
        $completed = [];
        if (! empty(session('registrasi.step_1'))) {
            $completed[] = 1;
        }
        if (! empty(session('registrasi.step_2'))) {
            $completed[] = 2;
        }

        return $completed;
    }
}