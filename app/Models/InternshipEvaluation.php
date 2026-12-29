<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InternshipEvaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'evaluator_id',
        'periode_penilaian',
        'nilai_kedisiplinan',
        'nilai_kompetensi',
        'nilai_kerjasama',
        'nilai_komunikasi',
        'nilai_inisiatif',
        'nilai_kualitas_kerja',
        'nilai_akhir',
        'predikat',
        'status_kelulusan',
        'kelebihan',
        'area_pengembangan',
        'catatan_mentor',
        'is_published',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'nilai_akhir' => 'decimal:2',
            'is_published' => 'boolean',
            'evaluated_at' => 'datetime',
        ];
    }

    public static function aspekLabels(): array
    {
        return [
            'nilai_kedisiplinan' => 'Kedisiplinan & Kehadiran',
            'nilai_kompetensi' => 'Kompetensi Teknis',
            'nilai_kerjasama' => 'Kerja Sama Tim',
            'nilai_komunikasi' => 'Komunikasi',
            'nilai_inisiatif' => 'Inisiatif & Kreativitas',
            'nilai_kualitas_kerja' => 'Kualitas Hasil Kerja',
        ];
    }

    public static function hitungNilaiDanPredikat(array $scores): array
    {
        $keys = array_keys(static::aspekLabels());
        $total = 0;
        foreach ($keys as $key) {
            $total += (int) ($scores[$key] ?? 0);
        }
        $avg = round($total / count($keys), 2);

        $predikat = match (true) {
            $avg >= 85 => 'A',
            $avg >= 75 => 'B',
            $avg >= 65 => 'C',
            $avg >= 55 => 'D',
            default => 'E',
        };

        return ['nilai_akhir' => $avg, 'predikat' => $predikat];
    }

    public function statusKelulusanLabel(): string
    {
        return match ($this->status_kelulusan) {
            'sangat_baik' => 'Lulus - Sangat Memuaskan',
            'lulus' => 'Lulus Magang',
            'perlu_bimbingan' => 'Perlu Bimbingan',
            'tidak_lulus' => 'Tidak Lulus',
            default => 'Dalam Proses',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status_kelulusan) {
            'sangat_baik', 'lulus' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'perlu_bimbingan' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'tidak_lulus' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        };
    }

    public function predikatDescription(): string
    {
        return match ($this->predikat) {
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            'D' => 'Kurang',
            'E' => 'Sangat Kurang',
            default => '-',
        };
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(InternshipApplication::class, 'application_id');
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluator_id');
    }
}
