<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Fitur 6 — Galeri Bacirita Wedding (Behind The Scenes). */
class BtsGallery extends Model
{
    use HasPublicMedia;

    public const TYPES = ['photo' => 'Foto', 'video' => 'Video'];

    public const MEDIA_FIELDS = ['photo', 'video_file', 'thumbnail'];

    protected $table = 'bts_galleries';

    protected $fillable = ['title', 'caption', 'media_type', 'photo', 'video_file', 'video_url', 'thumbnail', 'taken_at', 'sort_order', 'is_active'];

    protected $attributes = ['media_type' => 'photo', 'sort_order' => 0, 'is_active' => true];

    protected function casts(): array
    {
        return ['taken_at' => 'date', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopeShown(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('taken_at')->orderByDesc('id');
    }

    /** ID video YouTube dari berbagai format link (watch, youtu.be, shorts, embed). */
    public static function youtubeId(?string $url): ?string
    {
        if (blank($url)) {
            return null;
        }

        return preg_match('~(?:youtu\.be/|youtube\.com/(?:watch\?(?:.*&)?v=|embed/|shorts/|live/))([A-Za-z0-9_-]{11})~', $url, $m) ? $m[1] : null;
    }

    protected function youtube(): Attribute
    {
        return Attribute::get(fn () => self::youtubeId($this->video_url));
    }

    /** Sumber video langsung (file upload atau URL MP4). Null jika YouTube. */
    protected function videoSrc(): Attribute
    {
        return Attribute::get(function () {
            if ($this->video_file) {
                return self::publicUrl($this->video_file);
            }

            return ($this->video_url && ! $this->youtube) ? $this->video_url : null;
        });
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->photo));
    }

    protected function thumbUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->media_type !== 'video') {
                return $this->photo_url;
            }

            return self::publicUrl($this->thumbnail)
                ?? $this->photo_url
                ?? ($this->youtube ? "https://i.ytimg.com/vi/{$this->youtube}/hqdefault.jpg" : null);
        });
    }

    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->media_type === 'video' ? 'video' : 'photo',
            'title' => (string) $this->title,
            'caption' => (string) $this->caption,
            'date' => $this->taken_at?->locale('id')->translatedFormat('d M Y'),
            'thumb' => $this->thumb_url,
            'src' => $this->media_type === 'video' ? $this->video_src : $this->photo_url,
            'youtube' => $this->media_type === 'video' ? $this->youtube : null,
        ];
    }
}
