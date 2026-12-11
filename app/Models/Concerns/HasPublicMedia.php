<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Helper media untuk model konten Bacirita (Crew, Vendor, BtsGallery, HeroSlide).
 *
 * Model pemakai cukup mendefinisikan:
 *   public const MEDIA_FIELDS = ['photo'];            // kolom berisi 1 path file
 *   public const MEDIA_ARRAY_FIELDS = ['gallery'];    // kolom JSON berisi banyak path (opsional)
 *
 * File lama di disk "public" otomatis dihapus saat diganti / record dihapus.
 */
trait HasPublicMedia
{
    public static function bootHasPublicMedia(): void
    {
        static::updated(function ($model) {
            $orphans = array_diff($model->publicMediaPaths(true), $model->publicMediaPaths());

            if ($orphans) {
                Storage::disk('public')->delete(array_values($orphans));
            }
        });

        static::deleted(function ($model) {
            Storage::disk('public')->delete($model->publicMediaPaths());
        });
    }

    /** Path storage => URL publik. URL eksternal dibiarkan apa adanya. */
    public static function publicUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function publicMediaPaths(bool $original = false): array
    {
        $get = fn (string $field) => $original ? $this->getOriginal($field) : $this->getAttribute($field);

        $single = defined(static::class . '::MEDIA_FIELDS') ? static::MEDIA_FIELDS : [];
        $multi = defined(static::class . '::MEDIA_ARRAY_FIELDS') ? static::MEDIA_ARRAY_FIELDS : [];

        $paths = collect($single)->map($get);

        foreach ($multi as $field) {
            $value = $get($field);
            if (is_string($value)) {
                $value = json_decode($value, true);
            }
            $paths = $paths->merge(is_array($value) ? $value : []);
        }

        return $paths
            ->filter(fn ($path) => is_string($path) && $path !== '' && ! Str::startsWith($path, ['http://', 'https://', '//', 'data:']))
            ->unique()
            ->values()
            ->all();
    }
}
