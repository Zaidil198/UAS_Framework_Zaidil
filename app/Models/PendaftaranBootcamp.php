<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PendaftaranBootcamp extends Model
{
    protected $fillable =[
        'user_id',
        'nomor_pendaftaran',
        'nama_lengkap',
        'nik',
        'jenis_kelamin',
        'no_hp',
        'kota',
        'alamat',
        'jalur',
        'kampus',
        'nim',
        'perusahaan',
        'jabatan',
        'pendidikan_terakhir',
        'asal_institusi',
        'program_bootcamp',
        'gelombang_id',
        'pengalaman',
        'ukuran_kaos',
        'sumber_informasi',
        'catatan',
        'foto',
        'berkas',
        'setuju_syarat',
        'status'
    ];

    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function gelombang():BelongsTo 
    {
        return $this->belongsTo(Gelombang::class);
    }
}
