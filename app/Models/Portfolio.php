<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Portfolio extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'intimate'    => 'Intimate',
        'outdoor'     => 'Outdoor',
        'ballroom'    => 'Ballroom',
        'traditional' => 'Traditional',
    ];

    protected $fillable = [
        'couple_name',
        'event_date',
        'venue',
        'category',
        'concept',
        'cover_image',
        'gallery_images',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'event_date'     => 'date',
        'gallery_images' => 'array',
        'is_featured'    => 'boolean',
        'is_published'   => 'boolean',
        'sort_order'     => 'integer',
    ];

    /* ---------- Scope ---------- */

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /* ---------- Accessor ---------- */

    public function getCategoryLabelAttribute(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst((string) $this->category);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? Storage::disk('public')->url($this->cover_image) : null;
    }

    /** URL galeri sesuai urutan yang diatur admin (drag & drop di Filament). */
    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery_images ?? [])
            ->filter()
            ->map(fn (string $path) => Storage::disk('public')->url($path))
            ->values()
            ->all();
    }
}
