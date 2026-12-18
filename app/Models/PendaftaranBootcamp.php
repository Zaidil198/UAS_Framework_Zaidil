<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendaftaranBootcamp extends Model
{
    public const STATUS_MENUNGGU  = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK   = 'ditolak';

    protected $table = 'pendaftaran_bootcamp';

    protected $fillable = [
        'user_id', 'nomor_pendaftaran', 'nama_lengkap', 'nik', 'tanggal_lahir',
        'jenis_kelamin', 'no_hp', 'kota', 'alamat', 'jalur', 'kampus', 'nim',
        'perusahaan', 'jabatan', 'pendidikan_terakhir', 'asal_institusi',
        'program_bootcamp', 'gelombang_id', 'pengalaman', 'ukuran_kaos',
        'sumber_informasi', 'catatan', 'foto', 'berkas', 'setuju_syarat', 'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'setuju_syarat' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function gelombang()
    {
        return $this->belongsTo(Gelombang::class);
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset('storage/' . $this->foto) : null;
    }

    public function getBerkasUrlAttribute(): ?string
    {
        return $this->berkas ? asset('storage/' . $this->berkas) : null;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU  => 'Menunggu',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DITOLAK   => 'Ditolak',
            default                => ucfirst($this->status),
        };
    }
}