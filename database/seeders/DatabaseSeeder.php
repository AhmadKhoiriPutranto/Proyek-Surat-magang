<?php

namespace Database\Seeders;

use App\Models\ApplicationDocument;
use App\Models\ApprovalLog;
use App\Models\InternshipApplication;
use App\Models\InternshipEvaluation;
use App\Models\InterviewSchedule;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Di production, buat akun admin saja. Data contoh memakai password publik.
        if (app()->isProduction()) {
            $this->call(AdminSeeder::class);

            return;
        }

        // Ensure sample documents exist in private storage
        Storage::disk('local')->put('documents/sample-surat-pengantar.txt', "Contoh Dokumen Surat Pengantar Magang\nDigunakan sebagai data demonstrasi awal.");
        Storage::disk('local')->put('documents/sample-proposal-magang.txt', "Contoh Dokumen Proposal Magang\nDigunakan sebagai data demonstrasi awal.");
        Storage::disk('local')->put('documents/sample-cv-mahasiswa.txt', "Contoh Dokumen Curriculum Vitae (CV)\nDigunakan sebagai data demonstrasi awal.");

        $admin = User::updateOrCreate(
            ['email' => 'admin@surma.id'],
            [
                'name' => 'Administrator Utama',
                'password' => Hash::make('admin12345'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'no_hp' => '081200001111',
            ]
        );

        $staf = User::updateOrCreate(
            ['email' => 'administrasi@surma.id'],
            [
                'name' => 'Bagian Administrasi',
                'password' => Hash::make('staf12345'),
                'role' => 'administrasi',
                'email_verified_at' => now(),
                'no_hp' => '081200002222',
            ]
        );

    

        $mhs1 = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('mahasiswa12345'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
                'nim' => '2300000001',
                'asal_instansi' => 'Universitas Indonesia',
                'jurusan' => 'Teknik Informatika',
                'no_hp' => '081200003333',
            ]
        );

        $mhs2 = User::updateOrCreate(
            ['email' => 'siti@example.com'],
            [
                'name' => 'Siti Contoh',
                'password' => Hash::make('mahasiswa12345'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
                'nim' => '2300000002',
                'asal_instansi' => 'Politeknik Negeri Jakarta',
                'jurusan' => 'Administrasi Bisnis',
                'no_hp' => '081200004444',
            ]
        );

        $mhs3 = User::updateOrCreate(
            ['email' => 'andi@example.com'],
            [
                'name' => 'Andi Pratama',
                'password' => Hash::make('mahasiswa12345'),
                'role' => 'mahasiswa',
                'email_verified_at' => now(),
                'nim' => '2300000003',
                'asal_instansi' => 'SMKN 1 Jakarta',
                'jurusan' => 'Teknik Komputer dan Jaringan',
                'no_hp' => '081200005555',
            ]
        );

        // Application 1: Budi - Lulus Interview + Pengambilan Kartu Nama + Penilaian Kinerja
        $app1 = InternshipApplication::updateOrCreate(
            ['nomor_pengajuan' => 'SRM-2026-0001'],
            [
                'user_id' => $mhs1->id,
                'nama_lengkap' => $mhs1->name,
                'nim' => $mhs1->nim,
                'asal_instansi' => $mhs1->asal_instansi,
                'jurusan' => $mhs1->jurusan,
                'no_hp' => $mhs1->no_hp,
                'tempat_magang' => 'Divisi Teknologi Informasi',
                'posisi_magang' => 'Web Developer Intern',
                'tanggal_mulai' => now()->subDays(10)->toDateString(),
                'tanggal_selesai' => now()->addMonths(2)->toDateString(),
                'keperluan_surat' => 'Pemenuhan mata kuliah Kerja Praktik / Magang semester 6.',
                'status' => 'lulus_interview',
                'status_persetujuan_berkas' => 'disetujui',
                'catatan_berkas' => 'Seluruh dokumen lengkap dan valid. Dilanjutkan ke tahap interview.',
                'verified_by' => $staf->id,
                'verified_at' => now()->subDays(18),
                'hasil_interview' => 'lulus',
                'catatan_hasil_interview' => 'Pemahaman Laravel dan kerja sama tim sangat baik. Dinyatakan lulus tahap interview.',
                'info_tindak_lanjut_judul' => 'Pengambilan Kartu Nama / ID Card Magang',
                'info_tindak_lanjut' => "Selamat! Anda dinyatakan LULUS tahap interview.\n\nSilakan hadir untuk pengambilan Kartu Nama / ID Card Magang dan pengarahan awal (onboarding) dengan membawa KTM asli serta pas foto 3x4 (1 lembar, latar biru).",
                'tanggal_tindak_lanjut' => now()->addDays(2)->setTime(9, 30),
                'lokasi_tindak_lanjut' => 'Gedung Utama Lantai 2 — Bagian Administrasi & SDM',
                'pic_tindak_lanjut' => 'Ibu Rina (0812-0000-2222)',
                'decided_by' => $admin->id,
                'decided_at' => now()->subDays(12),
            ]
        );

        if ($app1->documents()->count() === 0) {
            ApplicationDocument::create([
                'application_id' => $app1->id,
                'jenis_dokumen' => 'surat_pengantar',
                'nama_dokumen' => 'Surat Pengantar Kampus UI',
                'file_path' => 'documents/sample-surat-pengantar.txt',
                'original_name' => 'surat-pengantar-budi.txt',
                'mime_type' => 'text/plain',
                'file_size' => 86,
                'status' => 'disetujui',
                'catatan_admin' => 'Stempel dan tanda tangan Dekan valid.',
                'reviewed_by' => $staf->id,
                'reviewed_at' => now()->subDays(18),
            ]);
            ApplicationDocument::create([
                'application_id' => $app1->id,
                'jenis_dokumen' => 'proposal',
                'nama_dokumen' => 'Proposal Rencana Magang TI',
                'file_path' => 'documents/sample-proposal-magang.txt',
                'original_name' => 'proposal-magang-budi.txt',
                'mime_type' => 'text/plain',
                'file_size' => 79,
                'status' => 'disetujui',
                'catatan_admin' => 'Sesuai dengan kebutuhan divisi TI.',
                'reviewed_by' => $staf->id,
                'reviewed_at' => now()->subDays(18),
            ]);
            ApplicationDocument::create([
                'application_id' => $app1->id,
                'jenis_dokumen' => 'cv',
                'nama_dokumen' => 'CV Terbaru Budi Santoso',
                'file_path' => 'documents/sample-cv-mahasiswa.txt',
                'original_name' => 'cv-budi-santoso.txt',
                'mime_type' => 'text/plain',
                'file_size' => 82,
                'status' => 'disetujui',
                'catatan_admin' => 'Terverifikasi.',
                'reviewed_by' => $staf->id,
                'reviewed_at' => now()->subDays(18),
            ]);
        }

        if ($app1->interviews()->count() === 0) {
            InterviewSchedule::create([
                'application_id' => $app1->id,
                'scheduled_by' => $admin->id,
                'tanggal_interview' => now()->subDays(14)->toDateString(),
                'waktu_mulai' => '10:00',
                'waktu_selesai' => '11:00',
                'metode' => 'online',
                'lokasi_atau_link' => 'https://meet.google.com/surma-interview-ti',
                'pewawancara' => 'Bapak Hendra Wijaya (Kepala Divisi TI)',
                'catatan' => 'Harap bergabung 10 menit sebelum jadwal dimulai.',
                'status' => 'selesai',
                'hasil' => 'lulus',
                'catatan_hasil' => 'Sangat direkomendasikan untuk posisi Web Developer Intern.',
            ]);
        }

        $scores = [
            'nilai_kedisiplinan' => 92,
            'nilai_kompetensi' => 88,
            'nilai_kerjasama' => 90,
            'nilai_komunikasi' => 86,
            'nilai_inisiatif' => 89,
            'nilai_kualitas_kerja' => 91,
        ];
        $calc = InternshipEvaluation::hitungNilaiDanPredikat($scores);

        InternshipEvaluation::updateOrCreate(
            ['application_id' => $app1->id],
            array_merge($scores, $calc, [
                'evaluator_id' => $admin->id,
                'periode_penilaian' => 'Evaluasi Berjalan (Bulan 1)',
                'status_kelulusan' => 'sangat_baik',
                'kelebihan' => 'Cepat beradaptasi dengan codebase Laravel, disiplin hadir tepat waktu, dan aktif berdiskusi.',
                'area_pengembangan' => 'Tingkatkan dokumentasi teknis dan cakupan automated testing.',
                'catatan_mentor' => 'Pertahankan performa yang sangat baik hingga akhir masa magang.',
                'is_published' => true,
                'evaluated_at' => now()->subDay(),
            ])
        );

        // Application 2: Siti - Interview Terjadwal
        $app2 = InternshipApplication::updateOrCreate(
            ['nomor_pengajuan' => 'SRM-2026-0002'],
            [
                'user_id' => $mhs2->id,
                'nama_lengkap' => $mhs2->name,
                'nim' => $mhs2->nim,
                'asal_instansi' => $mhs2->asal_instansi,
                'jurusan' => $mhs2->jurusan,
                'no_hp' => $mhs2->no_hp,
                'tempat_magang' => 'Divisi Administrasi & Data',
                'posisi_magang' => 'Data Analyst Intern',
                'tanggal_mulai' => now()->addWeeks(2)->toDateString(),
                'tanggal_selesai' => now()->addMonths(3)->toDateString(),
                'keperluan_surat' => 'Magang Industri wajib program D4.',
                'status' => 'interview_terjadwal',
                'status_persetujuan_berkas' => 'disetujui',
                'catatan_berkas' => 'Berkas sudah disetujui, menunggu pelaksanaan interview.',
                'verified_by' => $staf->id,
                'verified_at' => now()->subDays(2),
                'hasil_interview' => 'menunggu',
            ]
        );

        if ($app2->documents()->count() === 0) {
            ApplicationDocument::create([
                'application_id' => $app2->id,
                'jenis_dokumen' => 'surat_pengantar',
                'nama_dokumen' => 'Surat Pengantar PNJ',
                'file_path' => 'documents/sample-surat-pengantar.txt',
                'original_name' => 'surat-pengantar-siti.txt',
                'mime_type' => 'text/plain',
                'file_size' => 86,
                'status' => 'disetujui',
                'reviewed_by' => $staf->id,
                'reviewed_at' => now()->subDays(2),
            ]);
            ApplicationDocument::create([
                'application_id' => $app2->id,
                'jenis_dokumen' => 'cv',
                'nama_dokumen' => 'Curriculum Vitae Siti',
                'file_path' => 'documents/sample-cv-mahasiswa.txt',
                'original_name' => 'cv-siti.txt',
                'mime_type' => 'text/plain',
                'file_size' => 82,
                'status' => 'disetujui',
                'reviewed_by' => $staf->id,
                'reviewed_at' => now()->subDays(2),
            ]);
        }

        if ($app2->interviews()->count() === 0) {
            InterviewSchedule::create([
                'application_id' => $app2->id,
                'scheduled_by' => $staf->id,
                'tanggal_interview' => now()->addDays(3)->toDateString(),
                'waktu_mulai' => '13:30',
                'waktu_selesai' => '14:15',
                'metode' => 'offline',
                'lokasi_atau_link' => 'Ruang Rapat Melati Lt. 3, Gedung Utama',
                'pewawancara' => 'Ibu Rina Kusuma (Koordinator Administrasi)',
                'catatan' => 'Membawa fotokopi KTM dan alat tulis.',
                'status' => 'terjadwal',
                'hasil' => 'menunggu',
            ]);
        }

        // Application 3: Andi - Menunggu Verifikasi Berkas
        $app3 = InternshipApplication::updateOrCreate(
            ['nomor_pengajuan' => 'SRM-2026-0003'],
            [
                'user_id' => $mhs3->id,
                'nama_lengkap' => $mhs3->name,
                'nim' => $mhs3->nim,
                'asal_instansi' => $mhs3->asal_instansi,
                'jurusan' => $mhs3->jurusan,
                'no_hp' => $mhs3->no_hp,
                'tempat_magang' => 'Divisi Teknologi Informasi',
                'posisi_magang' => 'IT Support Intern',
                'tanggal_mulai' => now()->addWeeks(3)->toDateString(),
                'tanggal_selesai' => now()->addMonths(4)->toDateString(),
                'keperluan_surat' => 'Praktik Kerja Lapangan (PKL) siswa SMK kelas XII.',
                'status' => 'menunggu_verifikasi',
                'status_persetujuan_berkas' => 'menunggu',
            ]
        );

        if ($app3->documents()->count() === 0) {
            ApplicationDocument::create([
                'application_id' => $app3->id,
                'jenis_dokumen' => 'surat_pengantar',
                'nama_dokumen' => 'Surat Pengantar PKL SMKN 1',
                'file_path' => 'documents/sample-surat-pengantar.txt',
                'original_name' => 'surat-pengantar-andi.txt',
                'mime_type' => 'text/plain',
                'file_size' => 86,
                'status' => 'menunggu',
            ]);
            ApplicationDocument::create([
                'application_id' => $app3->id,
                'jenis_dokumen' => 'proposal',
                'nama_dokumen' => 'Proposal PKL Andi Pratama',
                'file_path' => 'documents/sample-proposal-magang.txt',
                'original_name' => 'proposal-andi.txt',
                'mime_type' => 'text/plain',
                'file_size' => 79,
                'status' => 'menunggu',
            ]);
        }

        // Seed approval logs
        if ($app1->logs()->count() === 0) {
            ApprovalLog::create([
                'application_id' => $app1->id,
                'user_id' => $mhs1->id,
                'aksi' => 'pengajuan_dibuat',
                'judul' => 'Pengajuan Magang Dibuat',
                'keterangan' => 'Mahasiswa mengunggah 3 dokumen persyaratan awal.',
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(20),
            ]);
            ApprovalLog::create([
                'application_id' => $app1->id,
                'user_id' => $staf->id,
                'aksi' => 'berkas_disetujui',
                'judul' => 'Struktur Berkas Disetujui',
                'keterangan' => 'Seluruh dokumen dinyatakan lengkap dan sesuai.',
                'created_at' => now()->subDays(18),
                'updated_at' => now()->subDays(18),
            ]);
            ApprovalLog::create([
                'application_id' => $app1->id,
                'user_id' => $admin->id,
                'aksi' => 'interview_dijadwalkan',
                'judul' => 'Jadwal Interview Ditetapkan',
                'keterangan' => 'Interview online melalui Google Meet bersama Bapak Hendra Wijaya.',
                'created_at' => now()->subDays(16),
                'updated_at' => now()->subDays(16),
            ]);
            ApprovalLog::create([
                'application_id' => $app1->id,
                'user_id' => $admin->id,
                'aksi' => 'lulus_interview',
                'judul' => 'Lulus Interview & Info Pengambilan Kartu Nama',
                'keterangan' => 'Instruksi pengambilan Kartu Nama / ID Card Magang telah dikirim ke mahasiswa.',
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(12),
            ]);
            ApprovalLog::create([
                'application_id' => $app1->id,
                'user_id' => $admin->id,
                'aksi' => 'penilaian_disimpan',
                'judul' => 'Penilaian Kinerja Diperbarui',
                'keterangan' => 'Nilai akhir: '.$calc['nilai_akhir'].' (Predikat '.$calc['predikat'].').',
                'created_at' => now()->subDay(),
                'updated_at' => now()->subDay(),
            ]);
        }

        if ($app2->logs()->count() === 0) {
            ApprovalLog::create([
                'application_id' => $app2->id,
                'user_id' => $staf->id,
                'aksi' => 'interview_dijadwalkan',
                'judul' => 'Jadwal Interview Ditetapkan',
                'keterangan' => 'Interview offline di Ruang Rapat Melati Lt. 3.',
            ]);
        }

        if ($app3->logs()->count() === 0) {
            ApprovalLog::create([
                'application_id' => $app3->id,
                'user_id' => $mhs3->id,
                'aksi' => 'pengajuan_dibuat',
                'judul' => 'Pengajuan Magang Dibuat',
                'keterangan' => 'Menunggu verifikasi berkas oleh Bagian Administrasi.',
            ]);
        }
    }
}
