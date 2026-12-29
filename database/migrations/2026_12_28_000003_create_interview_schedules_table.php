<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('interview_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('internship_applications')->cascadeOnDelete();
            $table->foreignId('scheduled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_interview');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai')->nullable();
            $table->string('metode')->default('offline');
            $table->string('lokasi_atau_link');
            $table->string('pewawancara')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->default('terjadwal');
            $table->string('hasil')->default('menunggu');
            $table->text('catatan_hasil')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interview_schedules');
    }
};
