<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Fitur 4 — Anggota Crew Bacirita Wedding (tampil di modal #tentang). */
class Crew extends Model
{
    use HasPublicMedia;

    /** Jumlah crew yang ditampilkan di halaman depan. */
    public const DISPLAY_LIMIT = 10;

    public const MEDIA_FIELDS = ['photo'];

    protected $fillable = ['name', 'position', 'photo', 'instagram_url', 'sort_order', 'is_active'];

    protected $attributes = ['sort_order' => 0, 'is_active' => true];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeShown(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->photo));
    }

    protected function initials(): Attribute
    {
        return Attribute::get(function () {
            $words = preg_split('/\s+/u', trim((string) $this->name)) ?: [];

            return mb_strtoupper(collect($words)->filter()->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('')) ?: 'BW';
        });
    }
}
