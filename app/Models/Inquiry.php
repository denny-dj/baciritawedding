<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inquiry extends Model
{
    use HasFactory;

    public const STATUSES = [
        'new'       => 'Baru',
        'contacted' => 'Sudah Dihubungi',
        'soft_hold' => 'Soft-Hold',
        'confirmed' => 'Confirmed / DP',
        'cancelled' => 'Batal',
    ];

    protected $fillable = [
        'couple_name',
        'whatsapp',
        'preferred_date',
        'package_id',
        'message',
        'status',
        'hold_expires_at',
        'admin_note',
        'ip_address',
    ];

    protected $casts = [
        'preferred_date'  => 'date',
        'hold_expires_at' => 'datetime',
    ];

    /* ---------- Relasi ---------- */

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /** Jadwal pada tanggal yang dipilih (relasi via kolom tanggal). */
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class, 'preferred_date', 'event_date');
    }

    /* ---------- Helper ---------- */

    public function isHoldExpired(): bool
    {
        return $this->status === 'soft_hold'
            && $this->hold_expires_at !== null
            && $this->hold_expires_at->isPast();
    }

    /** Normalisasi nomor ke format 62xxxxxxxx untuk link wa.me */
    public function getWhatsappLinkAttribute(): string
    {
        $number = preg_replace('/\D+/', '', (string) $this->whatsapp);
        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        }

        return 'https://wa.me/' . $number;
    }
}
