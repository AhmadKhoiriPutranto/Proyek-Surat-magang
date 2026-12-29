<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use App\Models\InternshipApplication;
use App\Models\InternshipEvaluation;
use App\Models\InterviewSchedule;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_pengajuan' => InternshipApplication::count(),
            'menunggu_verifikasi' => InternshipApplication::whereIn('status', ['menunggu_verifikasi', 'revisi_berkas'])->count(),
            'dokumen_pending' => ApplicationDocument::where('status', 'menunggu')->count(),
            'interview_terjadwal' => InterviewSchedule::whereIn('status', ['terjadwal', 'dijadwalkan_ulang'])->count(),
            'lulus_interview' => InternshipApplication::whereIn('status', ['lulus_interview', 'magang_aktif', 'selesai'])->count(),
            'total_mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'total_dinilai' => InternshipEvaluation::count(),
        ];

        $pendingApplications = InternshipApplication::with(['user', 'documents'])
            ->whereIn('status', ['menunggu_verifikasi', 'revisi_berkas', 'berkas_disetujui'])
            ->latest()
            ->take(6)
            ->get();

        $upcomingInterviews = InterviewSchedule::with('application.user')
            ->whereIn('status', ['terjadwal', 'dijadwalkan_ulang'])
            ->orderBy('tanggal_interview')
            ->orderBy('waktu_mulai')
            ->take(6)
            ->get();

        $recentLulus = InternshipApplication::with('user')
            ->where('hasil_interview', 'lulus')
            ->latest('decided_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'pendingApplications',
            'upcomingInterviews',
            'recentLulus'
        ));
    }
}
