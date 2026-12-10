<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    public const STATUSES = [
        'available' => 'Tersedia',
        'limited'   => 'Sisa 1 Slot',
        'booked'    => 'Booked / Penuh',
    ];

    protected $fillable = [
        'event_date',
        'status',
        'internal_note',
        'is_published',
    ];

    protected $casts = [
        'event_date'   => 'date',
        'is_published' => 'boolean',
    ];

    /**
     * Catatan internal TIDAK PERNAH ikut ter-serialize ke JSON/array publik.
     */
    protected $hidden = [
        'internal_note',
    ];

    /* ---------- Scope ---------- */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('event_date', '>=', today());
    }

    /* ---------- Accessor ---------- */

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function isBookable(): bool
    {
        return in_array($this->status, ['available', 'limited'], true);
    }
}
