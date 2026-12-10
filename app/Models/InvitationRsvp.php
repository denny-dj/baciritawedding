<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationRsvp extends Model
{
    use HasFactory;

    public const ATTENDANCE = [
        'hadir' => 'Hadir',
        'tidak_hadir' => 'Tidak Hadir',
        'ragu' => 'Masih Ragu',
    ];

    protected $fillable = [
        'invitation_id',
        'guest_name',
        'attendance',
        'guest_count',
        'message',
        'is_approved',
    ];

    protected $attributes = [
        'attendance' => 'hadir',
        'guest_count' => 1,
        'is_approved' => true,
    ];

    protected function casts(): array
    {
        return [
            'guest_count' => 'integer',
            'is_approved' => 'boolean',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true);
    }

    public function getAttendanceLabelAttribute(): string
    {
        return self::ATTENDANCE[$this->attendance] ?? ucfirst((string) $this->attendance);
    }

    /** Data aman untuk ditampilkan di halaman publik (tanpa id undangan, dll). */
    public function toPublicArray(): array
    {
        $name = (string) $this->guest_name;

        return [
            'id' => $this->id,
            'name' => $name,
            'initial' => mb_strtoupper(mb_substr(trim($name), 0, 1)) ?: '?',
            'attendance' => $this->attendance,
            'attendance_label' => $this->attendance_label,
            'message' => (string) $this->message,
            'time' => $this->created_at?->locale('id')->diffForHumans() ?? 'Baru saja',
        ];
    }
}
