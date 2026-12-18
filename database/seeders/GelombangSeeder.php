<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Gelombang;

class GelombangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gelombang::updateOrCreate(
            ['nama' => 'Batch 1'],
            ['kuota' => 20, 'tanggal_tutup' => now()->addDays(30)->toDateString()]
        );

        Gelombang::updateOrCreate(
            ['nama' => 'Batch 2'],
            ['kuota' => 15, 'tanggal_tutup' => now()->addDays(60)->toDateString()]
        );
    }
}