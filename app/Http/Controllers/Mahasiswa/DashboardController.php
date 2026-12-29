<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $applications = $user->applications()
            ->with(['documents', 'latestInterview', 'interviews', 'evaluation'])
            ->latest()
            ->get();

        $activeApplication = $applications->first();

        $docQuery = ApplicationDocument::whereIn('application_id', $applications->pluck('id'));
        $stats = [
            'total_pengajuan' => $applications->count(),
            'total_dokumen' => (clone $docQuery)->count(),
            'dokumen_disetujui' => (clone $docQuery)->where('status', 'disetujui')->count(),
            'dokumen_revisi' => (clone $docQuery)->where('status', 'revisi')->count(),
        ];

        $evaluation = $applications
            ->pluck('evaluation')
            ->filter(fn ($eval) => $eval && $eval->is_published)
            ->first();

        $upcomingInterview = $applications
            ->pluck('latestInterview')
            ->filter(fn ($interview) => $interview && in_array($interview->status, ['terjadwal', 'dijadwalkan_ulang'], true))
            ->sortBy('tanggal_interview')
            ->first();

        $hour = now()->hour;
        $greeting = match (true) {
            $hour < 11 => 'Selamat pagi',
            $hour < 15 => 'Selamat siang',
            $hour < 18 => 'Selamat sore',
            default => 'Selamat malam',
        };

        $events = [];
        $ranges = [];
        foreach ($applications as $app) {
            if (in_array($app->status, ['lulus_interview', 'magang_aktif', 'selesai'], true)) {
                $startDate = $app->tanggal_mulai->format('Y-m-d');
                $endDate = $app->tanggal_selesai->format('Y-m-d');
                $subtitle = $app->tempat_magang.($app->posisi_magang ? ' · '.$app->posisi_magang : '');

                $events[] = [
                    'date' => $startDate,
                    'type' => 'mulai',
                    'name' => $app->nama_lengkap,
                    'subtitle' => $subtitle,
                    'label' => 'Mulai Magang',
                ];
                $events[] = [
                    'date' => $endDate,
                    'type' => 'selesai',
                    'name' => $app->nama_lengkap,
                    'subtitle' => $subtitle,
                    'label' => 'Selesai Magang',
                ];
                $ranges[] = [
                    'start' => $startDate,
                    'end' => $endDate,
                    'name' => $app->nama_lengkap,
                    'subtitle' => $subtitle,
                    'status' => $app->statusLabel(),
                ];
            }

            foreach ($app->interviews as $iv) {
                $time = substr((string) $iv->waktu_mulai, 0, 5);
                if ($iv->waktu_selesai) {
                    $time .= '–'.substr((string) $iv->waktu_selesai, 0, 5);
                }
                $events[] = [
                    'date' => $iv->tanggal_interview->format('Y-m-d'),
                    'type' => 'interview',
                    'name' => $app->nama_lengkap,
                    'subtitle' => $app->tempat_magang,
                    'label' => 'Interview ('.($iv->metode === 'online' ? 'Online' : 'Offline').')',
                    'time' => $time.' WIB',
                ];
            }
        }

        $calendarData = [
            'today' => now()->format('Y-m-d'),
            'events' => $events,
            'ranges' => $ranges,
        ];

        return view('mahasiswa.dashboard', compact(
            'user',
            'applications',
            'activeApplication',
            'stats',
            'evaluation',
            'upcomingInterview',
            'greeting',
            'calendarData'
        ));
    }
}
