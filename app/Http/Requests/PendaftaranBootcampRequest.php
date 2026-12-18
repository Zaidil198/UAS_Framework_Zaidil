<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Gelombang;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PendaftaranBootcampRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('email')) {
            $this->merge(['email' => strtolower(trim((string) $this->email))]);
        }
        if ($this->has('no_hp')) {
            $this->merge(['no_hp' => str_replace([' ', '-'], '', (string) $this->no_hp)]);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $step = (int) $this->route('step');

        if ($step === 1) {
            return [
                'email'        => ['required', 'email', 'max:100', Rule::unique('users', 'email')],
                'no_hp'        => ['required', 'string', 'max:16', 'regex:/^(\+62|62|0)8[1-9][0-9]{6,11}$/'],
                'password'     => ['required', 'string', 'confirmed', Password::min(8)->letters()->numbers()],
                'nama_lengkap' => ['required', 'string', 'max:100', "regex:/^[a-zA-Z\s.'-]+$/"],
                'nik'          => ['required', 'digits:16', Rule::unique('pendaftaran_bootcamp', 'nik')],
                'tanggal_lahir'=> ['required', 'date', 'before_or_equal:' . now()->subYears(15)->toDateString()],
                'jenis_kelamin'=> ['required', Rule::in(['L', 'P'])],
                'kota'         => ['required', 'string', 'max:60'],
                'alamat'       => ['required', 'string', 'min:10', 'max:255'],
            ];
        }

        if ($step === 2) {
            return [
                'jalur'               => ['required', Rule::in(array_keys(config('bootcamp.jalur')))],
                'kampus'              => ['nullable', 'required_if:jalur,mahasiswa', 'string', 'max:100'],
                'nim'                 => ['nullable', 'required_if:jalur,mahasiswa', 'string', 'max:20', 'regex:/^[a-zA-Z0-9]+$/'],
                'perusahaan'          => ['nullable', 'required_if:jalur,karyawan', 'string', 'max:100'],
                'jabatan'             => ['nullable', 'required_if:jalur,karyawan', 'string', 'max:60'],
                'pendidikan_terakhir' => ['required', Rule::in(config('bootcamp.pendidikan_terakhir'))],
                'asal_institusi'      => ['required', 'string', 'max:100'],
                'program_bootcamp'    => ['required', Rule::in(config('bootcamp.program_bootcamp'))],
                'gelombang_id'        => [
                    'required', 'integer', 'exists:gelombang,id',
                    function ($attribute, $value, $fail) {
                        $gelombang = Gelombang::withCount('pendaftaran')->find($value);
                        if (!$gelombang) return;
                        if ($gelombang->tanggal_tutup->lt(today())) {
                            $fail('Gelombang pendaftaran sudah ditutup.');
                        } elseif ($gelombang->pendaftaran_count >= $gelombang->kuota) {
                            $fail('Kuota gelombang ini sudah penuh.');
                        }
                    },
                ],
                'pengalaman' => ['nullable', 'string', 'max:500'],
            ];
        }    
    
        return [
            'ukuran_kaos'      => ['required', Rule::in(config('bootcamp.ukuran_kaos'))],
            'sumber_informasi' => ['required', Rule::in(config('bootcamp.sumber_informasi'))],
            'catatan'          => ['nullable', 'string', 'max:500'],
            'foto'             => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=200'],
            'berkas'           => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'setuju_syarat'    => ['accepted'],
        ];
    }
    
    public function messages(): array
    {
        return [
            'kampus.required_if'     => 'Nama kampus wajib diisi untuk jalur Mahasiswa.',
            'nim.required_if'        => 'NIM wajib diisi untuk jalur Mahasiswa.',
            'perusahaan.required_if' => 'Nama perusahaan wajib diisi untuk jalur Karyawan.',
            'jabatan.required_if'    => 'Jabatan wajib diisi untuk jalur Karyawan.',
            'foto.dimensions'        => 'Foto minimal berukuran 200 x 200 piksel.',
            'setuju_syarat.accepted' => 'Anda harus menyetujui syarat dan ketentuan.',
            'nik.digits'             => 'NIK harus terdiri dari 16 digit angka.',
            'no_hp.regex'            => 'Format nomor HP Indonesia tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_lengkap'        => 'nama lengkap',
            'no_hp'               => 'nomor HP',
            'tanggal_lahir'       => 'tanggal lahir',
            'jenis_kelamin'       => 'jenis kelamin',
            'pendidikan_terakhir' => 'pendidikan terakhir',
            'asal_institusi'      => 'asal institusi',
            'program_bootcamp'    => 'program bootcamp',
            'gelombang_id'        => 'gelombang',
            'ukuran_kaos'         => 'ukuran kaos',
            'sumber_informasi'    => 'sumber informasi',
            'setuju_syarat'       => 'persetujuan syarat',
        ];
    }
}