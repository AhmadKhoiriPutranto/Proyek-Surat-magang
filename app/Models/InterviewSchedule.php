<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'scheduled_by',
        'tanggal_interview',
        'waktu_mulai',
        'waktu_selesai',
        'metode',
        'lokasi_atau_link',
        'pewawancara',
        'catatan',
        'status',
        'hasil',
        'catatan_hasil',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_interview' => 'date',
        ];
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'terjadwal' => 'Terjadwal',
            'selesai' => 'Selesai',
            'dijadwalkan_ulang' => 'Dijadwalkan Ulang',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            'terjadwal' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            'selesai' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'dijadwalkan_ulang' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'dibatalkan' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
    }

    public function hasilLabel(): string
    {
        return match ($this->hasil) {
            'lulus' => 'Lulus',
            'tidak_lulus' => 'Tidak Lulus',
            default => 'Menunggu Hasil',
        };
    }

    public function hasilBadgeClasses(): string
    {
        return match ($this->hasil) {
            'lulus' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'tidak_lulus' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-slate-100 text-slate-600 ring-slate-500/20',
        };
    }

    public function isUrl(): bool
    {
        return filter_var($this->lokasi_atau_link, FILTER_VALIDATE_URL) !== false;
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(InternshipApplication::class, 'application_id');
    }

    public function scheduler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scheduled_by');
    }
}
