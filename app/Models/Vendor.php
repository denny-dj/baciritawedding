<?php

namespace App\Models;

use App\Models\Concerns\HasPublicMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/** Fitur 5 & 12 — Vendor rekanan Bacirita Wedding beserta galeri hasil kerja sama. */
class Vendor extends Model
{
    use HasPublicMedia;

    /**
     * Kategori vendor: key => [label, deskripsi singkat, ikon heroicon (path SVG outline)].
     * Key disimpan di kolom `category`.
     */
    public const CATEGORIES = [
        'venue' => ['label' => 'Venue', 'desc' => 'Gedung, ballroom & masjid pilihan', 'icon' => 'M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Zm0 3h.008v.008h-.008v-.008Z'],
        'dekorasi' => ['label' => 'Dekorasi', 'desc' => 'Pelaminan, bunga & tata ruang', 'icon' => 'M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z'],
        'katering' => ['label' => 'Katering', 'desc' => 'Hidangan halal untuk tamu', 'icon' => 'M12 8.25v-1.5m0 1.5c-1.355 0-2.697.056-4.024.166C6.845 8.51 6 9.473 6 10.608v2.513m6-4.871c1.355 0 2.697.056 4.024.166C17.155 8.51 18 9.473 18 10.608v2.513M15 8.25v-1.5m-6 1.5v-1.5m12 9.75-1.5.75a3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 0-3 0 3.354 3.354 0 0 1-3 0 3.354 3.354 0 0 0-3 0 3.354 3.354 0 0 1-3 0L3 16.5m15-3.379a48.474 48.474 0 0 0-6-.371c-2.032 0-4.034.126-6 .371m12 0c.39.049.777.102 1.163.16 1.07.16 1.837 1.094 1.837 2.175v5.169c0 .621-.504 1.125-1.125 1.125H4.125A1.125 1.125 0 0 1 3 20.625v-5.17c0-1.08.768-2.014 1.837-2.174A47.78 47.78 0 0 1 6 13.12'],
        'busana' => ['label' => 'Busana', 'desc' => 'Gaun & busana pengantin syar\'i', 'icon' => 'M9.568 3H5.25A2.25 2.25 0 0 0 3 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 0 0 5.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 0 0 9.568 3Z'],
        'rias' => ['label' => 'Rias Pengantin', 'desc' => 'MUA & perawatan pengantin', 'icon' => 'M15.182 15.182a4.5 4.5 0 0 1-6.364 0M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Zm5.625 0c0 .414-.168.75-.375.75s-.375-.336-.375-.75.168-.75.375-.75.375.336.375.75Zm-.375 0h.008v.015h-.008V9.75Z'],
        'foto-video' => ['label' => 'Foto & Video', 'desc' => 'Dokumentasi momen terbaik', 'icon' => 'M6.827 6.175A2.31 2.31 0 0 1 5.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 0 0-1.134-.175 2.31 2.31 0 0 1-1.64-1.055l-.822-1.316a2.192 2.192 0 0 0-1.736-1.039 48.774 48.774 0 0 0-5.232 0 2.192 2.192 0 0 0-1.736 1.039l-.821 1.316ZM16.5 12.75a4.5 4.5 0 1 1-9 0 4.5 4.5 0 0 1 9 0Z'],
        'undangan' => ['label' => 'Undangan', 'desc' => 'Undangan cetak & souvenir', 'icon' => 'M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75'],
        'hiburan' => ['label' => 'Hiburan', 'desc' => 'Nasyid, hadrah & MC', 'icon' => 'm9 9 10.5-3m0 6.553v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 1 1-.99-3.467l2.31-.66a2.25 2.25 0 0 0 1.632-2.163Zm0 0V2.25L9 5.25v10.303m0 0v3.75a2.25 2.25 0 0 1-1.632 2.163l-1.32.377a1.803 1.803 0 0 1-.99-3.467l2.31-.66A2.25 2.25 0 0 0 9 15.553Z'],
    ];

    public const MEDIA_FIELDS = ['logo'];

    public const MEDIA_ARRAY_FIELDS = ['portfolio_photos'];

    protected $fillable = ['name', 'category', 'description', 'instagram_url', 'logo', 'portfolio_photos', 'sort_order', 'is_active'];

    protected $attributes = ['sort_order' => 0, 'is_active' => true];

    protected function casts(): array
    {
        return ['portfolio_photos' => 'array', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    /** Opsi Select di CMS: key => label. */
    public static function categoryOptions(): array
    {
        return collect(self::CATEGORIES)->map(fn (array $c) => $c['label'])->all();
    }

    public function scopeShown(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('name');
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn () => self::CATEGORIES[$this->category]['label'] ?? (string) $this->category);
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn () => self::publicUrl($this->logo));
    }

    protected function photoUrls(): Attribute
    {
        return Attribute::get(fn () => collect($this->portfolio_photos ?? [])
            ->map(fn ($p) => self::publicUrl(is_string($p) ? $p : null))
            ->filter()->values()->all());
    }

    /** Data aman untuk dikirim ke Alpine.js di halaman depan. */
    public function toPublicArray(): array
    {
        return [
            'id' => $this->id,
            'name' => (string) $this->name,
            'category' => (string) $this->category,
            'description' => (string) $this->description,
            'instagram' => $this->instagram_url ?: null,
            'logo' => $this->logo_url,
            'photos' => $this->photo_urls,
        ];
    }
}
