<?php

namespace App\Support;

use App\Models\BtsGallery;
use App\Models\Crew;
use App\Models\HeroSlide;
use App\Models\Vendor;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

/**
 * Helper data untuk partial landing page Bacirita Wedding.
 * Semua method "aman": jika tabel belum dimigrasi, hasilnya kosong (halaman tidak error).
 */
class Bacirita
{
    protected static array $memo = [];

    // ------------------------------------------------------------------
    // WhatsApp admin
    // ------------------------------------------------------------------

    public static function setting(): ?object
    {
        return self::memo('setting', fn () => class_exists(\App\Models\SiteSetting::class)
            ? \App\Models\SiteSetting::query()->first()
            : null);
    }

    /** Nomor WA admin format internasional 62xxxx (diambil dari site_settings). */
    public static function whatsappNumber(): string
    {
        return self::memo('wa', function () {
            $s = self::setting();
            $raw = $s?->formatted_whatsapp ?? $s?->whatsapp ?? $s?->whatsapp_number ?? '';

            return self::normalizePhone((string) $raw) ?? '';
        });
    }

    public static function waLink(string $text = ''): string
    {
        $number = self::whatsappNumber();

        return 'https://wa.me/' . $number . ($text !== '' ? '?text=' . rawurlencode($text) : '');
    }

    /** Link tombol "Konsultasi" / "Konsultasi Gratis". */
    public static function consultUrl(?string $text = null): string
    {
        return self::waLink($text ?? (string) config('bacirita.whatsapp.consult_text'));
    }

    /** 0812-3456-789 / +62 812 3456 789 / 8123456789 => 628123456789 */
    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '' || strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }

    // ------------------------------------------------------------------
    // Konten CMS
    // ------------------------------------------------------------------

    public static function crews(int $limit = Crew::DISPLAY_LIMIT): Collection
    {
        return self::memo("crews.$limit", fn () => self::tableReady('crews')
            ? Crew::query()->shown()->limit($limit)->get()
            : collect(), collect());
    }

    /** Vendor aktif dikelompokkan per kategori: ['venue' => [..], ...] (format publik). */
    public static function vendorsByCategory(): array
    {
        return self::memo('vendors', function () {
            if (! self::tableReady('vendors')) {
                return [];
            }

            return Vendor::query()->shown()->get()
                ->groupBy('category')
                ->map(fn (Collection $items) => $items->map->toPublicArray()->values()->all())
                ->all();
        }, []);
    }

    public static function btsItems(int $limit = 60): array
    {
        return self::memo("bts.$limit", fn () => self::tableReady('bts_galleries')
            ? BtsGallery::query()->shown()->limit($limit)->get()
                ->map->toPublicArray()
                ->filter(fn (array $i) => $i['thumb'] || $i['src'] || $i['youtube'])
                ->values()->all()
            : [], []);
    }

    public static function heroSlides(): array
    {
        return self::memo('hero', fn () => self::tableReady('hero_slides')
            ? HeroSlide::query()->shown()->get()
                ->map->toPublicArray()
                ->filter(fn (array $s) => $s['image'] || $s['video'])
                ->values()->all()
            : [], []);
    }

    /**
     * Daftar paket untuk dropdown form soft-hold: [['id' => .., 'name' => .., 'label' => ..]].
     * Kolom dibaca otomatis (name/title/nama, price/harga, is_active, sort_order).
     */
    public static function packages(): array
    {
        return self::memo('packages', function () {
            if (! self::tableReady('packages')) {
                return [];
            }

            $cols = Schema::getColumnListing('packages');
            $name = collect(['name', 'title', 'nama', 'package_name'])->first(fn ($c) => in_array($c, $cols, true));

            if (! $name) {
                return [];
            }

            $price = collect(['price', 'harga', 'price_start'])->first(fn ($c) => in_array($c, $cols, true));

            $query = DB::table('packages')
                ->when(in_array('is_active', $cols, true), fn ($q) => $q->where('is_active', true))
                ->when(in_array('deleted_at', $cols, true), fn ($q) => $q->whereNull('deleted_at'))
                ->when(in_array('sort_order', $cols, true), fn ($q) => $q->orderBy('sort_order'))
                ->when($price, fn ($q) => $q->orderBy($price))
                ->orderBy('id');

            return $query->get()->map(function ($row) use ($name, $price) {
                $label = (string) $row->{$name};
                if ($price && is_numeric($row->{$price}) && $row->{$price} > 0) {
                    $label .= ' — Rp ' . number_format((float) $row->{$price}, 0, ',', '.');
                }

                return ['id' => $row->id, 'name' => (string) $row->{$name}, 'label' => $label];
            })->all();
        }, []);
    }

    // ------------------------------------------------------------------
    // Internal
    // ------------------------------------------------------------------

    public static function tableReady(string $table): bool
    {
        return self::memo("table.$table", fn () => Schema::hasTable($table), false);
    }

    /** Cache per-request + tahan error (mis. DB belum siap) agar halaman depan tidak pernah 500. */
    protected static function memo(string $key, callable $resolver, mixed $fallback = null): mixed
    {
        if (array_key_exists($key, self::$memo)) {
            return self::$memo[$key];
        }

        try {
            return self::$memo[$key] = $resolver();
        } catch (Throwable $e) {
            Log::warning("[Bacirita] Gagal memuat {$key}: " . $e->getMessage());

            return self::$memo[$key] = $fallback;
        }
    }
}
