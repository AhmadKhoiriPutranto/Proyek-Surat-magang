<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ApprovalLog;
use App\Models\InternshipApplication;
use App\Models\InternshipEvaluation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EvaluationController extends Controller
{
    public function index(): View
    {
        $applications = InternshipApplication::with(['user', 'evaluation.evaluator'])
            ->whereIn('status', ['lulus_interview', 'magang_aktif', 'selesai'])
            ->latest()
            ->paginate(15);

        $allCount = InternshipEvaluation::count();
        $avgScore = InternshipEvaluation::avg('nilai_akhir');

        return view('admin.penilaian.index', compact('applications', 'allCount', 'avgScore'));
    }

    public function edit(InternshipApplication $application): View
    {
        $application->load(['user', 'evaluation.evaluator']);
        $evaluation = $application->evaluation ?? new InternshipEvaluation([
            'periode_penilaian' => 'Akhir Magang',
            'nilai_kedisiplinan' => 80,
            'nilai_kompetensi' => 80,
            'nilai_kerjasama' => 80,
            'nilai_komunikasi' => 80,
            'nilai_inisiatif' => 80,
            'nilai_kualitas_kerja' => 80,
            'status_kelulusan' => 'lulus',
            'is_published' => true,
        ]);

        $aspekLabels = InternshipEvaluation::aspekLabels();

        return view('admin.penilaian.edit', compact('application', 'evaluation', 'aspekLabels'));
    }

    public function store(Request $request, InternshipApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'periode_penilaian' => ['required', 'string', 'max:255'],
            'nilai_kedisiplinan' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_kompetensi' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_kerjasama' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_komunikasi' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_inisiatif' => ['required', 'integer', 'min:0', 'max:100'],
            'nilai_kualitas_kerja' => ['required', 'integer', 'min:0', 'max:100'],
            'status_kelulusan' => ['required', 'in:proses,lulus,sangat_baik,perlu_bimbingan,tidak_lulus'],
            'kelebihan' => ['nullable', 'string', 'max:2000'],
            'area_pengembangan' => ['nullable', 'string', 'max:2000'],
            'catatan_mentor' => ['nullable', 'string', 'max:2000'],
            'is_published' => ['nullable', 'boolean'],
            'mark_completed' => ['nullable', 'boolean'],
        ]);

        $calc = InternshipEvaluation::hitungNilaiDanPredikat($validated);

        $evaluation = InternshipEvaluation::updateOrCreate(
            ['application_id' => $application->id],
            [
                'evaluator_id' => $request->user()->id,
                'periode_penilaian' => $validated['periode_penilaian'],
                'nilai_kedisiplinan' => $validated['nilai_kedisiplinan'],
                'nilai_kompetensi' => $validated['nilai_kompetensi'],
                'nilai_kerjasama' => $validated['nilai_kerjasama'],
                'nilai_komunikasi' => $validated['nilai_komunikasi'],
                'nilai_inisiatif' => $validated['nilai_inisiatif'],
                'nilai_kualitas_kerja' => $validated['nilai_kualitas_kerja'],
                'nilai_akhir' => $calc['nilai_akhir'],
                'predikat' => $calc['predikat'],
                'status_kelulusan' => $validated['status_kelulusan'],
                'kelebihan' => $validated['kelebihan'] ?? null,
                'area_pengembangan' => $validated['area_pengembangan'] ?? null,
                'catatan_mentor' => $validated['catatan_mentor'] ?? null,
                'is_published' => $request->boolean('is_published', true),
                'evaluated_at' => now(),
            ]
        );

        if ($request->boolean('mark_completed')) {
            $application->update(['status' => 'selesai']);
        }

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => 'penilaian_disimpan',
            'judul' => 'Penilaian Kinerja Magang Disimpan',
            'keterangan' => "Nilai Akhir: {$evaluation->nilai_akhir} (Predikat {$evaluation->predikat}) — ".$evaluation->statusKelulusanLabel(),
        ]);

        return redirect()->route('admin.penilaian.index')
            ->with('success', 'Penilaian kinerja '.$application->nama_lengkap.' berhasil disimpan (Nilai: '.$evaluation->nilai_akhir.' / '.$evaluation->predikat.').');
    }
}
