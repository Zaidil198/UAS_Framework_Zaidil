<?php

namespace App\Models;

use App\Models\PendaftaranBootcamp;
use Illuminate\Database\Eloquent\Model;

class Gelombang extends Model
{
    protected $fillable =[
        'nama', 
        'kuota',
        'tanggal_tutup'
    ];

}
