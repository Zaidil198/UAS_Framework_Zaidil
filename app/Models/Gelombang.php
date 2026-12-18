<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    protected $table = 'gelombang';
    protected $fillable = ['nama', 'kuota', 'tanggal_tutup'];
    protected $casts = ['tanggal_tutup' => 'date'];

    public function pendaftaran()
    {
        return $this->hasMany(PendaftaranBootcamp::class, 'gelombang_id');
    }

    public function getSisaKuotaAttribute(): int
    {
        $terpakai = $this->pendaftaran_count ?? $this->pendaftaran()->count();
        return max(0, $this->kuota - $terpakai);
    }
}