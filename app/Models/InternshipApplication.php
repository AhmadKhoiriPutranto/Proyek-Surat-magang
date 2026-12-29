<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InternshipApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nomor_pengajuan',
        'nama_lengkap',
        'nim',
        'asal_instansi',
        'jurusan',
        'no_hp',
        'tempat_magang',
        'posisi_magang',
        'tanggal_mulai',
        'tanggal_selesai',
        'keperluan_surat',
        'status',
        'status_persetujuan_berkas',
        'catatan_berkas',
        'verified_by',
        'verified_at',
        'hasil_interview',
        'catatan_hasil_interview',
        'info_tindak_lanjut_judul',
        'info_tindak_lanjut',
        'tanggal_tindak_lanjut',
        'lokasi_tindak_lanjut',
        'pic_tindak_lanjut',
        'decided_by',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'verified_at' => 'datetime',
            'decided_at' => 'datetime',
            'tanggal_tindak_lanjut' => 'datetime',
        ];
    }

    public static function generateNomor(): string
    {
        $year = now()->format('Y');
        $last = static::where('nomor_pengajuan', 'like', "SRM-{$year}-%")
            ->orderByDesc('id')
            ->value('nomor_pengajuan');

        $next = 1;
        if ($last && preg_match('/(\d+)$/', $last, $matches)) {
            $next = (int) $matches[1] + 1;
        }

        return sprintf('SRM-%s-%04d', $year, $next);
    }

    public static function statusOptions(): array
    {
        return [
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'revisi_berkas' => 'Perlu Revisi Berkas',
            'berkas_disetujui' => 'Berkas Disetujui',
            'interview_terjadwal' => 'Interview Terjadwal',
            'lulus_interview' => 'Lulus Interview',
            'tidak_lulus' => 'Tidak Lulus Interview',
            'magang_aktif' => 'Magang Aktif',
            'selesai' => 'Magang Selesai',
            'ditolak' => 'Pengajuan Ditolak',
        ];
    }

    public function statusLabel(): string
    {
        return static::statusOptions()[$this->status] ?? ucfirst(str_replace('_', ' ', $this->status));
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'menunggu_verifikasi' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'revisi_berkas' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            'berkas_disetujui' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            'interview_terjadwal' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'lulus_interview' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'magang_aktif' => 'bg-teal-50 text-teal-700 ring-teal-600/20',
            'selesai' => 'bg-slate-100 text-slate-700 ring-slate-600/20',
            'tidak_lulus', 'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
    }

    public function berkasStatusLabel(): string
    {
        return match ($this->status_persetujuan_berkas) {
            'disetujui' => 'Disetujui',
            'revisi' => 'Perlu Revisi',
            'ditolak' => 'Ditolak',
            default => 'Menunggu Review',
        };
    }

    public function berkasBadgeClasses(): string
    {
        return match ($this->status_persetujuan_berkas) {
            'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'revisi' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        };
    }

    public function progressStep(): int
    {
        return match ($this->status) {
            'menunggu_verifikasi', 'revisi_berkas' => 1,
            'berkas_disetujui' => 2,
            'interview_terjadwal' => 3,
            'lulus_interview' => 4,
            'magang_aktif', 'selesai' => 5,
            default => 1,
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function decider(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ApplicationDocument::class, 'application_id');
    }

    public function interviews(): HasMany
    {
        return $this->hasMany(InterviewSchedule::class, 'application_id')->orderByDesc('tanggal_interview');
    }

    public function latestInterview(): HasOne
    {
        return $this->hasOne(InterviewSchedule::class, 'application_id')->latestOfMany('id');
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(InternshipEvaluation::class, 'application_id');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(ApprovalLog::class, 'application_id')->latest();
    }
}
