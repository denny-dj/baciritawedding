<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use App\Support\Bacirita;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Fitur 7 — Slide Hero (foto klien atau video). */
class HeroSlide extends Model
{
    use HasPublicMedia;

    public const TYPES = ['image' => 'Foto', 'video' => 'Video'];

    public const CTA_ACTIONS = [
        'konsultasi' => 'Konsultasi via WhatsApp Admin',
        'booking' => 'Booking Tanggal (#kalender)',
        'url' => 'Link khusus',
    ];

    public const MEDIA_FIELDS = ['image', 'video_file'];

    protected $fillable = [
        'media_type', 'image', 'video_file', 'video_url',
        'eyebrow', 'title', 'subtitle',
        'cta_label', 'cta_action', 'cta_url',
        'sort_order', 'is_active',
    ];

    protected $attributes = ['media_type' => 'image', 'cta_action' => 'konsultasi', 'sort_order' => 0, 'is_active' => true];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeShown(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->image));
    }

    protected function videoSrc(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->video_file) ?? ($this->video_url ?: null));
    }

    public function toPublicArray(): array
    {
        $isVideo = $this->media_type === 'video' && $this->video_src;

        [$href, $external] = match ($this->cta_action) {
            'booking' => ['#kalender', false],
            'url' => [$this->cta_url ?: '#kalender', str_starts_with((string) $this->cta_url, 'http')],
            default => [Bacirita::consultUrl(), true],
        };

        return [
            'id' => $this->id,
            'type' => $isVideo ? 'video' : 'image',
            'image' => $this->image_url,
            'video' => $isVideo ? $this->video_src : null,
            'eyebrow' => $this->eyebrow ?: config('bacirita.hero.eyebrow'),
            'title' => $this->title ?: config('bacirita.hero.title'),
            'subtitle' => $this->subtitle ?: config('bacirita.hero.subtitle'),
            'cta_label' => $this->cta_label ?: ($this->cta_action === 'booking' ? 'Booking Tanggal' : 'Konsultasi Gratis'),
            'cta_href' => $href,
            'cta_external' => $external,
        ];
    }
}
