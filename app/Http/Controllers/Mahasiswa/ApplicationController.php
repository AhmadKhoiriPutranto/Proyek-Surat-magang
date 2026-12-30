<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ApplicationDocument;
use App\Models\ApprovalLog;
use App\Models\InternshipApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with(['documents', 'latestInterview', 'evaluation'])
            ->latest()
            ->paginate(10);

        return view('mahasiswa.pengajuan.index', compact('applications'));
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $jenisOptions = ApplicationDocument::jenisOptions();

        return view('mahasiswa.pengajuan.create', compact('user', 'jenisOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:50'],
            'asal_instansi' => ['required', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'tempat_magang' => ['required', 'string', 'max:255'],
            'posisi_magang' => ['nullable', 'string', 'max:255'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'keperluan_surat' => ['nullable', 'string', 'max:2000'],
            'documents' => ['required', 'array', 'min:1'],
            'documents.*.jenis_dokumen' => ['required', 'string', 'in:'.implode(',', array_keys(ApplicationDocument::jenisOptions()))],
            'documents.*.nama_dokumen' => ['required', 'string', 'max:255'],
            'documents.*.file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,svg', 'max:5120'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'asal_instansi.required' => 'Asal sekolah/universitas wajib diisi.',
            'tempat_magang.required' => 'Unit / tempat magang wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'documents.required' => 'Minimal unggah 1 dokumen persyaratan.',
            'documents.*.file.required' => 'Setiap baris dokumen wajib memilih file.',
            'documents.*.file.mimes' => 'Format file yang diizinkan: PDF, DOCX, PNG, SVG (serta DOC, JPG, JPEG).',
            'documents.*.file.max' => 'Ukuran maksimal tiap file adalah 5 MB.',
        ]);

        $user = $request->user();

        $application = DB::transaction(function () use ($validated, $request, $user) {
            $app = InternshipApplication::create([
                'user_id' => $user->id,
                'nomor_pengajuan' => InternshipApplication::generateNomor(),
                'nama_lengkap' => $validated['nama_lengkap'],
                'nim' => $validated['nim'] ?? $user->nim,
                'asal_instansi' => $validated['asal_instansi'],
                'jurusan' => $validated['jurusan'] ?? $user->jurusan,
                'no_hp' => $validated['no_hp'] ?? $user->no_hp,
                'tempat_magang' => $validated['tempat_magang'],
                'posisi_magang' => $validated['posisi_magang'] ?? null,
                'tanggal_mulai' => $validated['tanggal_mulai'],
                'tanggal_selesai' => $validated['tanggal_selesai'],
                'keperluan_surat' => $validated['keperluan_surat'] ?? null,
                'status' => 'menunggu_verifikasi',
                'status_persetujuan_berkas' => 'menunggu',
            ]);

            $uploadedCount = 0;
            foreach ($request->file('documents', []) as $index => $docFiles) {
                $file = $docFiles['file'] ?? null;
                if (! $file) {
                    continue;
                }

                $meta = $validated['documents'][$index];
                $path = $file->store('documents/'.$app->id, 'local');

                ApplicationDocument::create([
                    'application_id' => $app->id,
                    'jenis_dokumen' => $meta['jenis_dokumen'],
                    'nama_dokumen' => $meta['nama_dokumen'],
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'status' => 'menunggu',
                ]);
                $uploadedCount++;
            }

            ApprovalLog::create([
                'application_id' => $app->id,
                'user_id' => $user->id,
                'aksi' => 'pengajuan_dibuat',
                'judul' => 'Pengajuan Magang Dibuat',
                'keterangan' => "Mahasiswa mengajukan permohonan magang dengan {$uploadedCount} dokumen.",
            ]);

            // Sync basic profile info if empty
            $user->update(array_filter([
                'nim' => $user->nim ?: ($validated['nim'] ?? null),
                'asal_instansi' => $user->asal_instansi ?: $validated['asal_instansi'],
                'jurusan' => $user->jurusan ?: ($validated['jurusan'] ?? null),
                'no_hp' => $user->no_hp ?: ($validated['no_hp'] ?? null),
            ]));

            return $app;
        });

        return redirect()->route('pengajuan.show', $application)
            ->with('success', 'Pengajuan '.$application->nomor_pengajuan.' berhasil dikirim! Anda juga dapat menambah dokumen lainnya kapan saja.');
    }

    public function show(Request $request, InternshipApplication $application): View
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        $application->load([
            'documents.reviewer',
            'interviews.scheduler',
            'evaluation.evaluator',
            'verifier',
            'decider',
            'logs.user',
        ]);

        $jenisOptions = ApplicationDocument::jenisOptions();

        return view('mahasiswa.pengajuan.show', compact('application', 'jenisOptions'));
    }

    public function storeDocument(Request $request, InternshipApplication $application): RedirectResponse
    {
        abort_unless($application->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'documents' => ['required', 'array', 'min:1'],
            'documents.*.jenis_dokumen' => ['required', 'string', 'in:'.implode(',', array_keys(ApplicationDocument::jenisOptions()))],
            'documents.*.nama_dokumen' => ['required', 'string', 'max:255'],
            'documents.*.file' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,svg', 'max:5120'],
        ], [
            'documents.*.file.mimes' => 'Format file yang diizinkan: PDF, DOCX, PNG, SVG (serta DOC, JPG, JPEG).',
            'documents.*.file.max' => 'Ukuran maksimal tiap file adalah 5 MB.',
        ]);

        $count = 0;
        foreach ($request->file('documents', []) as $index => $docFiles) {
            $file = $docFiles['file'] ?? null;
            if (! $file) {
                continue;
            }
            $meta = $validated['documents'][$index];
            $path = $file->store('documents/'.$application->id, 'local');

            ApplicationDocument::create([
                'application_id' => $application->id,
                'jenis_dokumen' => $meta['jenis_dokumen'],
                'nama_dokumen' => $meta['nama_dokumen'],
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'status' => 'menunggu',
            ]);
            $count++;
        }

        if ($application->status === 'revisi_berkas') {
            $application->update([
                'status' => 'menunggu_verifikasi',
                'status_persetujuan_berkas' => 'menunggu',
            ]);
        }

        ApprovalLog::create([
            'application_id' => $application->id,
            'user_id' => $request->user()->id,
            'aksi' => 'dokumen_diunggah',
            'judul' => 'Dokumen Tambahan Diunggah',
            'keterangan' => "Mahasiswa mengunggah {$count} dokumen tambahan.",
        ]);

        return back()->with('success', "{$count} dokumen berhasil ditambahkan dan menunggu verifikasi admin.");
    }

    public function destroyDocument(Request $request, ApplicationDocument $document): RedirectResponse
    {
        abort_unless($document->application->user_id === $request->user()->id, 403);

        if ($document->status === 'disetujui') {
            return back()->with('error', 'Dokumen yang sudah disetujui tidak dapat dihapus.');
        }

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $name = $document->nama_dokumen;
        $appId = $document->application_id;
        $document->delete();

        ApprovalLog::create([
            'application_id' => $appId,
            'user_id' => $request->user()->id,
            'aksi' => 'dokumen_dihapus',
            'judul' => 'Dokumen Dihapus',
            'keterangan' => "Mahasiswa menghapus dokumen: {$name}.",
        ]);

        return back()->with('success', "Dokumen \"{$name}\" berhasil dihapus.");
    }

    public function previewDocument(Request $request, ApplicationDocument $document): BinaryFileResponse
    {
        $user = $request->user();
        abort_unless(
            $user->isStaff() || $document->application->user_id === $user->id,
            403
        );

        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'File tidak ditemukan.');

        $fullPath = Storage::disk('local')->path($document->file_path);
        $ext = strtolower(pathinfo($document->original_name, PATHINFO_EXTENSION));

        $mime = match ($ext) {
            'pdf' => 'application/pdf',
            'jpg', 'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
            'txt' => 'text/plain; charset=utf-8',
            default => $document->mime_type ?: 'application/octet-stream',
        };

        $inlineExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'svg', 'txt'];
        $disposition = in_array($ext, $inlineExtensions, true) ? 'inline' : 'attachment';
        $safeName = str_replace(['"', "\r", "\n"], '', $document->original_name);

        $headers = [
            'Content-Type' => $mime,
            'Content-Disposition' => $disposition.'; filename="'.$safeName.'"',
            'X-Content-Type-Options' => 'nosniff',
        ];

        if ($ext === 'svg') {
            $headers['Content-Security-Policy'] = "sandbox; default-src 'none'; style-src 'unsafe-inline'";
        }

        return response()->file($fullPath, $headers);
    }

    public function downloadDocument(Request $request, ApplicationDocument $document): StreamedResponse
    {
        $user = $request->user();
        abort_unless(
            $user->isStaff() || $document->application->user_id === $user->id,
            403
        );

        abort_unless(Storage::disk('local')->exists($document->file_path), 404, 'File tidak ditemukan.');

        return Storage::disk('local')->download($document->file_path, $document->original_name);
    }

    public function documents(Request $request): View
    {
        $user = $request->user();
        $applications = $user->applications()->with('documents.reviewer')->latest()->get();
        $jenisOptions = ApplicationDocument::jenisOptions();

        return view('mahasiswa.dokumen.index', compact('applications', 'jenisOptions'));
    }

    public function interviews(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with(['interviews.scheduler'])
            ->latest()
            ->get();

        return view('mahasiswa.interview.index', compact('applications'));
    }

    public function evaluations(Request $request): View
    {
        $applications = $request->user()
            ->applications()
            ->with(['evaluation.evaluator'])
            ->latest()
            ->get();

        return view('mahasiswa.penilaian.index', compact('applications'));
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        $googleConfigured = filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));

        return view('mahasiswa.profil', compact('user', 'googleConfigured'));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['nullable', 'string', 'max:50'],
            'asal_instansi' => ['nullable', 'string', 'max:255'],
            'jurusan' => ['nullable', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'confirmed', Password::min(6)],
        ]);

        $payload = [
            'name' => $validated['name'],
            'nim' => $validated['nim'] ?? null,
            'asal_instansi' => $validated['asal_instansi'] ?? null,
            'jurusan' => $validated['jurusan'] ?? null,
            'no_hp' => $validated['no_hp'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
