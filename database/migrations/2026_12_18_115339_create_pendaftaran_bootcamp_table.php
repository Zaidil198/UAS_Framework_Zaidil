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
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nomor_pendaftaran', 30)->unique();
            $table->string('nama_lengkap', 100);
            $table->char('nik', 16)->unique();
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin', 1);
            $table->string('no_hp', 20);
            $table->string('kota', 60);
            $table->text('alamat');
            $table->string('jalur', 20);
            $table->string('kampus', 100)->nullable();
            $table->string('nim', 20)->nullable();
            $table->string('perusahaan', 100)->nullable();
            $table->string('jabatan', 60)->nullable();
            $table->string('pendidikan_terakhir', 50);
            $table->string('asal_institusi', 100);
            $table->string('program_bootcamp', 100);
            $table->foreignId('gelombang_id')->nullable()->constrained('gelombang')->nullOnDelete();
            $table->text('pengalaman')->nullable();
            $table->string('ukuran_kaos', 10);
            $table->string('sumber_informasi', 50);
            $table->text('catatan')->nullable();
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