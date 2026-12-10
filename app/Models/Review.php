<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Review extends Model
{
    use HasFactory;

    public const PLATFORMS = [
        'instagram_story' => 'Instagram Story',
        'instagram_feed'  => 'Instagram Feed',
        'bridestory'      => 'Bridestory',
        'google'          => 'Google Review',
    ];

    protected $fillable = [
        'couple_name',
        'package_id',
        'platform',
        'quote',
        'rating',
        'screenshot',
        'source_url',
        'instagram_handle',
        'posted_at',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'rating'       => 'integer',
        'posted_at'    => 'date',
        'is_published' => 'boolean',
        'sort_order'   => 'integer',
    ];

    /* ---------- Relasi ---------- */

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    /* ---------- Scope ---------- */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /* ---------- Accessor ---------- */

    public function getPlatformLabelAttribute(): string
    {
        return self::PLATFORMS[$this->platform] ?? $this->platform;
    }

    public function getScreenshotUrlAttribute(): ?string
    {
        return $this->screenshot ? Storage::disk('public')->url($this->screenshot) : null;
    }
}
