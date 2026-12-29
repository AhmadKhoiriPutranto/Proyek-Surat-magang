<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('nomor_pengajuan')->unique();
            $table->string('nama_lengkap');
            $table->string('nim')->nullable();
            $table->string('asal_instansi');
            $table->string('jurusan')->nullable();
            $table->string('no_hp')->nullable();
            $table->string('tempat_magang');
            $table->string('posisi_magang')->nullable();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->text('keperluan_surat')->nullable();

            $table->string('status')->default('menunggu_verifikasi');
            $table->string('status_persetujuan_berkas')->default('menunggu');
            $table->text('catatan_berkas')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();

            $table->string('hasil_interview')->default('menunggu');
            $table->text('catatan_hasil_interview')->nullable();

            $table->string('info_tindak_lanjut_judul')->nullable();
            $table->text('info_tindak_lanjut')->nullable();
            $table->dateTime('tanggal_tindak_lanjut')->nullable();
            $table->string('lokasi_tindak_lanjut')->nullable();
            $table->string('pic_tindak_lanjut')->nullable();

            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_applications');
    }
};
