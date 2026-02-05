<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Intern extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'nama',
        'divisi',
        'institusi',
        'jenis_kelamin',
        'periode_mulai',
        'periode_selesai',
        'pembimbing',
        'status',
        'status_reason',
        'telepon',
        'alamat',
    ];

    protected $casts = [
        'periode_mulai' => 'date',
        'periode_selesai' => 'date',
    ];

    /**
     * Get the user that owns the intern.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get status label in Indonesian
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'aktif' => 'Aktif',
            'nonaktif' => 'Non-aktif',
            'selesai' => 'Selesai',
            default => $this->status,
        };
    }

    /**
     * Get status badge class
     */
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'aktif' => 'badge-success',
            'nonaktif' => 'badge-danger',
            'selesai' => 'badge-info',
            default => 'badge-secondary',
        };
    }

    /**
     * Get formatted internship period
     */
    public function getPeriodeLabelAttribute(): string
    {
        if ($this->periode_mulai && $this->periode_selesai) {
            return $this->periode_mulai->format('d M Y') . ' - ' . $this->periode_selesai->format('d M Y');
        }
        return '-';
    }
}
