<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use App\Models\ApprovalLog;
use App\Models\InternshipApplication;
use App\Models\InterviewSchedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $query = InternshipApplication::with(['user', 'documents', 'latestInterview', 'evaluation'])
            ->latest();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('asal_instansi', 'like', "%{$search}%")
                    ->orWhere('tempat_magang', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $applications = $query->paginate(12)->withQueryString();
        $statusOptions = InternshipApplication::statusOptions();

        return view('admin.pengajuan.index', compact('applications', 'statusOptions'));
    }

    public function show(InternshipApplication $application): View
    {
        $application->load([
            'user',
            'documents.reviewer',
            'interviews.scheduler',
            'evaluation.evaluator',
            'verifier',
            'decider',
            'logs.user',
        ]);

        $statusOptions = InternshipApplication::statusOptions();
        $latestInterview = $application->interviews->first();

        return view('admin.pengajuan.show', compact(
            'application',
            'statusOptions',
            'latestInterview'
        ));
    }

    public function reviewDocument(Request $request, ApplicationDocument $document): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:menunggu,disetujui,revisi,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $document->update([
            'status' => $validated['status'],
            'catatan_admin' => $validated['catatan_admin'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        ApprovalLog::create([
            'application_id' => $document->application_id,
            'user_id' => $request->user()->id,
            'aksi' => 'dokumen_'.$validated['status'],
            'judul' => 'Review Dokumen: '.$document->nama_dokumen,
            'keterangan' => 'Status diubah menjadi '.$document->statusLabel().($validated['catatan_admin'] ? ' — '.$validated['catatan_admin'] : '.'),
        ]);

        return back()->with('success', 'Review untuk dokumen "'.$document->nama_dokumen.'" berhasil disimpan.');
    }

    public function approveFiles(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status_persetujuan_berkas' => ['required', 'in:menunggu,disetujui,revisi,ditolak'],
            'catatan_berkas' => ['nullable', 'string', 'max:2000'],
            'approve_all_documents' => ['nullable', 'boolean'],
        ]);

        $newAppStatus = match ($validated['status_persetujuan_berkas']) {
            'disetujui' => in_array($application->status, ['menunggu_verifikasi', 'revisi_berkas'], true) ? 'berkas_disetujui' : $application->status,
            'revisi' => 'revisi_berkas',
            'ditolak' => 'ditolak',
            default => 'menunggu_verifikasi',
        };

        $application->update([
            'status_persetujuan_berkas' => $validated['status_persetujuan_berkas'],
            'catatan_berkas' => $validated['catatan_berkas'] ?? null,
            'status' => $newAppStatus,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        if ($validated['status_persetujuan_berkas'] === 'disetujui' && $request->boolean('approve_all_documents')) {
            $application->documents()
                ->where('status', '!=', 'disetujui')
                ->update([
                    'status' => 'disetujui',
                    'reviewed_by' => $request->user()->id,
                    'reviewed_at' => now(),
                ]);
        }

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => 'persetujuan_berkas_'.$validated['status_persetujuan_berkas'],
            'judul' => 'Struktur Persetujuan Berkas: '.$application->berkasStatusLabel(),
            'keterangan' => $validated['catatan_berkas'] ?: 'Admin memperbarui status persetujuan keseluruhan berkas mahasiswa.',
        ]);

        return back()->with('success', 'Status persetujuan berkas mahasiswa berhasil diperbarui.');
    }

    public function storeInterview(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'interview_id' => ['nullable', 'integer', 'exists:interview_schedules,id'],
            'tanggal_interview' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['nullable'],
            'metode' => ['required', 'in:offline,online'],
            'lokasi_atau_link' => ['required', 'string', 'max:500'],
            'pewawancara' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', 'in:terjadwal,selesai,dijadwalkan_ulang,dibatalkan'],
        ], [
            'tanggal_interview.required' => 'Tanggal interview wajib diisi.',
            'waktu_mulai.required' => 'Waktu mulai wajib diisi.',
            'lokasi_atau_link.required' => 'Lokasi ruang atau link meeting wajib diisi.',
        ]);

        $interviewId = $validated['interview_id'] ?? null;
        unset($validated['interview_id']);

        if ($interviewId) {
            $schedule = InterviewSchedule::where('application_id', $application->id)->findOrFail($interviewId);
            $schedule->update(array_merge($validated, [
                'scheduled_by' => $request->user()->id,
            ]));
            $judulLog = 'Jadwal Interview Diperbarui';
        } else {
            $schedule = InterviewSchedule::create(array_merge($validated, [
                'application_id' => $application->id,
                'scheduled_by' => $request->user()->id,
            ]));
            $judulLog = 'Jadwal Interview Ditetapkan';
        }

        if (in_array($validated['status'], ['terjadwal', 'dijadwalkan_ulang'], true)
            && ! in_array($application->status, ['lulus_interview', 'magang_aktif', 'selesai'], true)) {
            $application->update(['status' => 'interview_terjadwal']);
        }

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => 'interview_dijadwalkan',
            'judul' => $judulLog,
            'keterangan' => sprintf(
                '%s pukul %s (%s) — %s',
                $schedule->tanggal_interview->translatedFormat('d F Y'),
                substr((string) $schedule->waktu_mulai, 0, 5),
                strtoupper($schedule->metode),
                $schedule->lokasi_atau_link
            ),
        ]);

        return back()->with('success', $judulLog.' berhasil disimpan dan langsung terlihat oleh mahasiswa.');
    }

    public function decideInterview(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'hasil_interview' => ['required', 'in:menunggu,lulus,tidak_lulus'],
            'catatan_hasil_interview' => ['nullable', 'string', 'max:2000'],
            'status_aplikasi' => ['nullable', 'in:interview_terjadwal,lulus_interview,tidak_lulus,magang_aktif,selesai'],
            'info_tindak_lanjut_judul' => ['nullable', 'string', 'max:255'],
            'info_tindak_lanjut' => ['nullable', 'string', 'max:4000'],
            'tanggal_tindak_lanjut' => ['nullable', 'date'],
            'lokasi_tindak_lanjut' => ['nullable', 'string', 'max:500'],
            'pic_tindak_lanjut' => ['nullable', 'string', 'max:255'],
        ]);

        $statusAplikasi = $validated['status_aplikasi'] ?? match ($validated['hasil_interview']) {
            'lulus' => 'lulus_interview',
            'tidak_lulus' => 'tidak_lulus',
            default => $application->status,
        };

        $application->update([
            'hasil_interview' => $validated['hasil_interview'],
            'catatan_hasil_interview' => $validated['catatan_hasil_interview'] ?? null,
            'status' => $statusAplikasi,
            'info_tindak_lanjut_judul' => $validated['info_tindak_lanjut_judul'] ?? null,
            'info_tindak_lanjut' => $validated['info_tindak_lanjut'] ?? null,
            'tanggal_tindak_lanjut' => $validated['tanggal_tindak_lanjut'] ?? null,
            'lokasi_tindak_lanjut' => $validated['lokasi_tindak_lanjut'] ?? null,
            'pic_tindak_lanjut' => $validated['pic_tindak_lanjut'] ?? null,
            'decided_by' => $request->user()->id,
            'decided_at' => now(),
        ]);

        if ($latest = $application->latestInterview()->first()) {
            $latest->update([
                'hasil' => $validated['hasil_interview'],
                'catatan_hasil' => $validated['catatan_hasil_interview'] ?? $latest->catatan_hasil,
                'status' => in_array($validated['hasil_interview'], ['lulus', 'tidak_lulus'], true) ? 'selesai' : $latest->status,
            ]);
        }

        $judul = match ($validated['hasil_interview']) {
            'lulus' => 'Mahasiswa Dinyatakan Lulus Interview',
            'tidak_lulus' => 'Hasil Interview: Tidak Lulus',
            default => 'Hasil Interview Diperbarui',
        };

        if (! empty($validated['info_tindak_lanjut_judul'])) {
            $judul .= ' — '.$validated['info_tindak_lanjut_judul'];
        }

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => $validated['hasil_interview'] === 'lulus' ? 'lulus_interview' : 'keputusan_interview',
            'judul' => $judul,
            'keterangan' => $validated['info_tindak_lanjut'] ?: $validated['catatan_hasil_interview'],
        ]);

        return back()->with('success', 'Keputusan interview dan informasi tindak lanjut berhasil disimpan!');
    }

    public function updateStatus(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(InternshipApplication::statusOptions()))],
        ]);

        $application->update(['status' => $validated['status']]);

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => 'status_diubah',
            'judul' => 'Status Pengajuan Diperbarui',
            'keterangan' => 'Status diubah menjadi: '.$application->statusLabel(),
        ]);

        return back()->with('success', 'Status pengajuan diperbarui menjadi '.$application->statusLabel().'.');
    }

    public function documents(Request $request): View
    {
        $query = ApplicationDocument::with(['application.user', 'reviewer'])->latest();

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($jenis = $request->query('jenis')) {
            $query->where('jenis_dokumen', $jenis);
        }

        $documents = $query->paginate(15)->withQueryString();
        $jenisOptions = ApplicationDocument::jenisOptions();

        return view('admin.dokumen.index', compact('documents', 'jenisOptions'));
    }

    public function interviews(Request $request): View
    {
        $query = InterviewSchedule::with(['application.user', 'scheduler'])
            ->orderBy('tanggal_interview')
            ->orderBy('waktu_mulai');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        $interviews = $query->paginate(15)->withQueryString();

        $schedulableApplications = InternshipApplication::whereNotIn('status', ['ditolak', 'tidak_lulus', 'selesai'])
            ->orderByDesc('id')
            ->get();

        return view('admin.interview.index', compact('interviews', 'schedulableApplications'));
    }

    public function quickSchedule(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'application_id' => ['required', 'exists:internship_applications,id'],
            'tanggal_interview' => ['required', 'date'],
            'waktu_mulai' => ['required'],
            'waktu_selesai' => ['nullable'],
            'metode' => ['required', 'in:offline,online'],
            'lokasi_atau_link' => ['required', 'string', 'max:500'],
            'pewawancara' => ['nullable', 'string', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:2000'],
        ]);

        $application = InternshipApplication::findOrFail($validated['application_id']);

        $schedule = InterviewSchedule::create([
            'application_id' => $application->id,
            'scheduled_by' => $request->user()->id,
            'tanggal_interview' => $validated['tanggal_interview'],
            'waktu_mulai' => $validated['waktu_mulai'],
            'waktu_selesai' => $validated['waktu_selesai'] ?? null,
            'metode' => $validated['metode'],
            'lokasi_atau_link' => $validated['lokasi_atau_link'],
            'pewawancara' => $validated['pewawancara'] ?? null,
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'terjadwal',
        ]);

        if (! in_array($application->status, ['lulus_interview', 'magang_aktif', 'selesai'], true)) {
            $application->update(['status' => 'interview_terjadwal']);
        }

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => 'interview_dijadwalkan',
            'judul' => 'Jadwal Interview Ditetapkan',
            'keterangan' => $schedule->tanggal_interview->translatedFormat('d F Y').' pukul '.substr((string) $schedule->waktu_mulai, 0, 5),
        ]);

        return back()->with('success', 'Jadwal interview untuk '.$application->nama_lengkap.' berhasil dibuat.');
    }

    public function students(Request $request): View
    {
        $query = User::where('role', 'mahasiswa')
            ->withCount('applications')
            ->with('latestApplication')
            ->latest();

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('asal_instansi', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(15)->withQueryString();

        return view('admin.mahasiswa.index', compact('students'));
    }
}
