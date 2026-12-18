<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Gelombang;
use App\Models\PendaftaranBootcamp;
use Database\Seeders\GelombangSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class PendaftaranBootcampTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RolePermissionSeeder::class, GelombangSeeder::class]);
        Storage::fake('public');
    }

    public function test_tidak_bisa_lompat_ke_step_3(): void
    {
        $this->get(route('registrasi.step', 3))
            ->assertRedirect(route('registrasi.step', 1));
    }

    public function test_validasi_step_1_gagal_dan_password_terenkripsi_di_session(): void
    {
        $this->post(route('registrasi.store', 1), [])->assertSessionHasErrors(['email', 'nik']);

        $this->post(route('registrasi.store', 1), $this->step1Data())
            ->assertRedirect(route('registrasi.step', 2));

        $encrypted = session('registrasi.step_1.password');
        $this->assertNotEquals('Password123', $encrypted);
        $this->assertEquals('Password123', Crypt::decryptString($encrypted));
    }

    public function test_validasi_kondisional_jalur_mahasiswa_dan_karyawan(): void
    {
        $gelombang = Gelombang::first();
        $this->withSession(['registrasi.step_1' => $this->step1Session()]);

        $this->post(route('registrasi.store', 2), [
            'jalur' => 'mahasiswa', 'pendidikan_terakhir' => 'D3',
            'asal_institusi' => 'LP3I', 'program_bootcamp' => 'UI/UX Design',
            'gelombang_id' => $gelombang->id,
        ])->assertSessionHasErrors(['kampus', 'nim']);

        $this->post(route('registrasi.store', 2), [
            'jalur' => 'karyawan', 'pendidikan_terakhir' => 'D3',
            'asal_institusi' => 'LP3I', 'program_bootcamp' => 'UI/UX Design',
            'gelombang_id' => $gelombang->id,
        ])->assertSessionHasErrors(['perusahaan', 'jabatan']);
    }

    public function test_gelombang_ditutup_ditolak(): void
    {
        $tutup = Gelombang::create([
            'nama' => 'Batch Lama', 'kuota' => 10,
            'tanggal_tutup' => now()->subDay()->toDateString(),
        ]);

        $this->withSession(['registrasi.step_1' => $this->step1Session()]);
        $this->post(route('registrasi.store', 2), [
            'jalur' => 'umum', 'pendidikan_terakhir' => 'SMA/SMK',
            'asal_institusi' => 'SMAN 1', 'program_bootcamp' => 'UI/UX Design',
            'gelombang_id' => $tutup->id,
        ])->assertSessionHasErrors(['gelombang_id']);
    }

    public function test_alur_lengkap_registrasi_bukti_pdf_dan_cek_status(): void
    {
        $gelombang = Gelombang::first();

        $this->post(route('registrasi.store', 1), $this->step1Data())
            ->assertRedirect(route('registrasi.step', 2));

        $this->post(route('registrasi.store', 2), [
            'jalur' => 'mahasiswa', 'kampus' => 'LP3I Karawang', 'nim' => '2026001',
            'pendidikan_terakhir' => 'D3', 'asal_institusi' => 'LP3I Karawang',
            'program_bootcamp' => 'Fullstack Web Laravel', 'gelombang_id' => $gelombang->id,
        ])->assertRedirect(route('registrasi.step', 3));

        $this->post(route('registrasi.store', 3), [])
            ->assertSessionHasErrors(['foto', 'berkas', 'setuju_syarat']);

        $res = $this->post(route('registrasi.store', 3), [
            'ukuran_kaos' => 'L', 'sumber_informasi' => 'Instagram',
            'foto' => UploadedFile::fake()->image('foto.jpg', 400, 400),
            'berkas' => UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf'),
            'setuju_syarat' => '1',
        ]);
        $res->assertRedirect(route('registrasi.sukses'));
        $this->assertFalse(session()->has('registrasi.step_1'));

        $pendaftaran = PendaftaranBootcamp::first();
        $expectedNomor = 'REG-' . now()->year . '-0001';
        $this->assertEquals($expectedNomor, $pendaftaran->nomor_pendaftaran);
        $this->assertTrue($pendaftaran->user->hasRole('mahasiswa'));
        Storage::disk('public')->assertExists($pendaftaran->foto);
        Storage::disk('public')->assertExists($pendaftaran->berkas);

        $this->get(route('registrasi.bukti', ['nomor' => $expectedNomor, 'email' => 'budi@example.test']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->post(route('cek-status.cek'), [
            'nomor_pendaftaran' => $expectedNomor,
            'email' => 'budi@example.test',
        ])->assertOk()->assertSee('Menunggu');
    }

    private function step1Data(): array
    {
        return [
            'email' => 'budi@example.test', 'no_hp' => '0812-3456-7890',
            'password' => 'Password123', 'password_confirmation' => 'Password123',
            'nama_lengkap' => 'Budi Santoso', 'nik' => '3215010101010001',
            'tanggal_lahir' => '2005-01-01', 'jenis_kelamin' => 'L',
            'kota' => 'Karawang', 'alamat' => 'Jl. Ahmad Yani No. 10 Karawang',
        ];
    }

    private function step1Session(): array
    {
        $data = $this->step1Data();
        $data['password'] = Crypt::encryptString($data['password']);
        unset($data['password_confirmation']);
        return $data;
    }
}