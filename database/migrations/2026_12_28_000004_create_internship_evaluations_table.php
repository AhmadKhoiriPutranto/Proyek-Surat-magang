<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->unique()->constrained('internship_applications')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('periode_penilaian')->default('Akhir Magang');
            $table->unsignedTinyInteger('nilai_kedisiplinan')->default(0);
            $table->unsignedTinyInteger('nilai_kompetensi')->default(0);
            $table->unsignedTinyInteger('nilai_kerjasama')->default(0);
            $table->unsignedTinyInteger('nilai_komunikasi')->default(0);
            $table->unsignedTinyInteger('nilai_inisiatif')->default(0);
            $table->unsignedTinyInteger('nilai_kualitas_kerja')->default(0);
            $table->decimal('nilai_akhir', 5, 2)->default(0);
            $table->string('predikat', 2)->nullable();
            $table->string('status_kelulusan')->default('proses');
            $table->text('kelebihan')->nullable();
            $table->text('area_pengembangan')->nullable();
            $table->text('catatan_mentor')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_evaluations');
    }
};
