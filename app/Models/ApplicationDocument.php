<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'jenis_dokumen',
        'nama_dokumen',
        'file_path',
        'original_name',
        'mime_type',
        'file_size',
        'status',
        'catatan_admin',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'file_size' => 'integer',
        ];
    }

    public static function jenisOptions(): array
    {
        return [
            'surat_pengantar' => 'Surat Pengantar Kampus/SMK/SMA',
            'surat_persetujuan_magang' => 'Surat Persetujuan Magang',
            'moa' => 'MoA dari Instansi',
            'proposal' => 'Proposal Magang',
            'cv' => 'Curriculum Vitae (CV)',
            'transkrip' => 'Transkrip Nilai',
            'ktp_ktm' => 'KTP / KTM / Kartu Pelajar',
            'portofolio' => 'Portofolio',
            'surat_pernyataan' => 'Surat Pernyataan / Pakta Integritas',
            'lainnya' => 'Dokumen Pendukung Lainnya',
        ];
    }

    public function jenisLabel(): string
    {
        return static::jenisOptions()[$this->jenis_dokumen] ?? ucfirst(str_replace('_', ' ', $this->jenis_dokumen));
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'disetujui' => 'Disetujui',
            'revisi' => 'Perlu Revisi',
            'ditolak' => 'Ditolak',
            default => 'Menunggu Review',
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'disetujui' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'revisi' => 'bg-orange-50 text-orange-700 ring-orange-600/20',
            'ditolak' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        };
    }

    public function formattedSize(): string
    {
        $bytes = $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2).' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return $bytes.' B';
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(InternshipApplication::class, 'application_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
