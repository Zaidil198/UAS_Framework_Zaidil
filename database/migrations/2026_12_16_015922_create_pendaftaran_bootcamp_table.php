<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftaran_bootcamp', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nulllOnDelete();
            $table->string('nomor_pendaftaran' ,30)->unique();
            $table->string('nama_lengkap');
            $table->string('nik' ,16)->unique();
            $table->string('jenis_kelamin' ,1);
            $table->string('no_hp');
            $table->string('kota');
            $table->string('alamat');
            $table->string('jalur', 20);
            $table->string('kampus')->nullable();
            $table->string('nim', 20)->nullable();
            $table->string('perusahaan')->nullable();
            $table->string('jabatan')->nullable();
            $table->string('pendidikan_terakhir');
            $table->string('asal_institusi');
            $table->string('program_bootcamp');
            $table->foreignId('gelombang_id')->nulllOnDelete();
            $table->string('pengalaman')->nullable();
            $table->string('ukuran_kaos');
            $table->string('sumber_informasi');
            $table->string('catatan')->nullable();
            $table->string('foto')->nullable();
            $table->string('berkas')->nullable();
            $table->boolean('setuju_syarat')->default(false);
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_bootcamp');
    }
};
