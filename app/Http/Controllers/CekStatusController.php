<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PendaftaranBootcamp;

class CekStatusController extends Controller
{
    public function index()
    {
        return view('cek-status.index');
    }

    public function cek(Request $request)
    {
        $data = $request->validate([
            'nomor_pendaftaran' => ['required', 'string', 'max:30'],
            'email'             => ['required', 'email'],
        ]);

        $email = strtolower(trim($data['email']));

        $pendaftaran = PendaftaranBootcamp::with(['user', 'gelombang'])
            ->where('nomor_pendaftaran', $data['nomor_pendaftaran'])
            ->whereHas('user', fn ($q) => $q->where('email', $email))
            ->first();

        if (!$pendaftaran) {
            return back()->withInput()->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        return view('cek-status.index', compact('pendaftaran'));
    }
}