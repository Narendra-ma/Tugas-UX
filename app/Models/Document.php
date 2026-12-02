<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Document extends Model
{
    public const CATEGORIES = [
        'perjanjian' => 'Perjanjian sewa',
        'bukti_bayar' => 'Bukti bayar',
        'identitas' => 'Identitas',
        'lainnya' => 'Lainnya',
    ];

    /** Bukti asli untuk kedua pihak, tidak boleh dihapus. */
    public const PERMANENT = ['perjanjian', 'bukti_bayar'];

    public const PURGE_DAYS = 30;

    protected $fillable = ['category', 'path', 'original_name', 'uploaded_by'];

    public function isPermanent(): bool
    {
        return in_array($this->category, self::PERMANENT, true);
    }

    /** Tanggal foto identitas dihapus otomatis, null kalau tidak berlaku. */
    public function purgeOn(): ?Carbon
    {
        if ($this->category !== 'identitas' || $this->booking->status !== 'selesai') {
            return null;
        }

        return $this->booking->end_date->copy()->addDays(self::PURGE_DAYS);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
