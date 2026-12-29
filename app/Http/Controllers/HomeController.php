<?php

namespace App\Http\Controllers;

use App\Models\InternshipApplication;
use App\Models\InterviewSchedule;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $stats = [
            'mahasiswa' => User::where('role', 'mahasiswa')->count(),
            'pengajuan' => InternshipApplication::count(),
            'lulus' => InternshipApplication::whereIn('status', ['lulus_interview', 'magang_aktif', 'selesai'])->count(),
            'interview' => InterviewSchedule::whereIn('status', ['terjadwal', 'dijadwalkan_ulang'])->count(),
        ];

        $allMagang = InternshipApplication::query()
            ->select(['id', 'nama_lengkap', 'asal_instansi', 'tempat_magang', 'posisi_magang', 'tanggal_mulai', 'tanggal_selesai', 'status'])
            ->whereIn('status', ['lulus_interview', 'magang_aktif', 'selesai'])
            ->orderBy('tanggal_mulai')
            ->get();

        $allInterview = InterviewSchedule::query()
            ->with(['application:id,nama_lengkap,asal_instansi,tempat_magang'])
            ->select(['id', 'application_id', 'tanggal_interview', 'waktu_mulai', 'waktu_selesai', 'metode', 'status'])
            ->whereIn('status', ['terjadwal', 'dijadwalkan_ulang'])
            ->orderBy('tanggal_interview')
            ->orderBy('waktu_mulai')
            ->get();

        $jadwalMagang = $allMagang->take(4);
        $jadwalInterview = $allInterview->take(4);
        $calendarData = $this->buildCalendarData($allMagang, $allInterview);

        return view('home', compact('stats', 'jadwalMagang', 'jadwalInterview', 'calendarData'));
    }

    public function schedule(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $statusFilter = $request->query('status', '');

        $magangQuery = InternshipApplication::query()
            ->select(['id', 'nama_lengkap', 'asal_instansi', 'tempat_magang', 'posisi_magang', 'tanggal_mulai', 'tanggal_selesai', 'status'])
            ->whereIn('status', ['lulus_interview', 'magang_aktif', 'selesai'])
            ->orderBy('tanggal_mulai');

        if ($search !== '') {
            $magangQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('asal_instansi', 'like', "%{$search}%")
                    ->orWhere('tempat_magang', 'like', "%{$search}%")
                    ->orWhere('posisi_magang', 'like', "%{$search}%");
            });
        }

        if (in_array($statusFilter, ['lulus_interview', 'magang_aktif', 'selesai'], true)) {
            $magangQuery->where('status', $statusFilter);
        }

        $jadwalMagangAll = (clone $magangQuery)->get();
        $jadwalMagang = $magangQuery->paginate(12)->withQueryString();

        $interviewQuery = InterviewSchedule::query()
            ->with(['application:id,nama_lengkap,asal_instansi,tempat_magang'])
            ->select(['id', 'application_id', 'tanggal_interview', 'waktu_mulai', 'waktu_selesai', 'metode', 'status'])
            ->whereIn('status', ['terjadwal', 'dijadwalkan_ulang'])
            ->orderBy('tanggal_interview')
            ->orderBy('waktu_mulai');

        if ($search !== '') {
            $interviewQuery->whereHas('application', function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('asal_instansi', 'like', "%{$search}%")
                    ->orWhere('tempat_magang', 'like', "%{$search}%");
            });
        }

        $jadwalInterview = $interviewQuery->get();
        $calendarData = $this->buildCalendarData($jadwalMagangAll, $jadwalInterview);

        return view('jadwal-magang', compact('jadwalMagang', 'jadwalInterview', 'search', 'statusFilter', 'calendarData'));
    }

    /**
     * Build privacy-safe public calendar payload (no email, phone, NIM, or meeting URLs).
     */
    private function buildCalendarData(Collection $magangList, Collection $interviewList): array
    {
        $events = [];
        $ranges = [];

        foreach ($magangList as $item) {
            $startDate = $item->tanggal_mulai->format('Y-m-d');
            $endDate = $item->tanggal_selesai->format('Y-m-d');
            $subtitle = $item->asal_instansi.' · '.$item->tempat_magang;

            $events[] = [
                'date' => $startDate,
                'type' => 'mulai',
                'name' => $item->nama_lengkap,
                'subtitle' => $subtitle,
                'label' => 'Mulai Magang',
            ];

            $events[] = [
                'date' => $endDate,
                'type' => 'selesai',
                'name' => $item->nama_lengkap,
                'subtitle' => $subtitle,
                'label' => 'Selesai Magang',
            ];

            $ranges[] = [
                'start' => $startDate,
                'end' => $endDate,
                'name' => $item->nama_lengkap,
                'subtitle' => $subtitle,
                'status' => $item->statusLabel(),
            ];
        }

        foreach ($interviewList as $iv) {
            $time = substr((string) $iv->waktu_mulai, 0, 5);
            if ($iv->waktu_selesai) {
                $time .= '–'.substr((string) $iv->waktu_selesai, 0, 5);
            }

            $events[] = [
                'date' => $iv->tanggal_interview->format('Y-m-d'),
                'type' => 'interview',
                'name' => $iv->application?->nama_lengkap ?? 'Mahasiswa',
                'subtitle' => ($iv->application?->asal_instansi ?? '-').' · '.($iv->application?->tempat_magang ?? '-'),
                'label' => 'Interview ('.($iv->metode === 'online' ? 'Online' : 'Offline').')',
                'time' => $time.' WIB',
            ];
        }

        return [
            'today' => now()->format('Y-m-d'),
            'events' => $events,
            'ranges' => $ranges,
        ];
    }
}
