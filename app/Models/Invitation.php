<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Invitation extends Model
{
    use HasFactory;

    /** Pilihan tema undangan. */
    public const THEMES = [
        'classic-islamic' => 'Classic Islamic (Hijau & Emas)',
        'monochrome-editorial' => 'Monochrome Editorial (Hitam & Putih)',
        'pure-ivory' => 'Pure Ivory Minimalist (Gading & Taupe)',
    ];

    /** Zona waktu Indonesia => label singkat. */
    public const TIMEZONES = [
        'Asia/Jakarta' => 'WIB',
        'Asia/Makassar' => 'WITA',
        'Asia/Jayapura' => 'WIT',
    ];

    public const DEFAULT_TIMEZONE = 'Asia/Makassar';

    /**
     * Asumsi durasi acara (jam) untuk Google Calendar & status countdown,
     * karena skema hanya menyimpan jam mulai.
     */
    public const EVENT_DURATION_HOURS = [
        'akad' => 2,
        'resepsi' => 3,
    ];

    public const DEFAULT_QUOTE_TITLE = 'QS. Ar-Rum: 21';

    public const DEFAULT_QUOTE_TEXT = 'Dan di antara tanda-tanda (kebesaran)-Nya ialah Dia menciptakan pasangan-pasangan untukmu dari jenismu sendiri, agar kamu cenderung dan merasa tenteram kepadanya, dan Dia menjadikan di antaramu rasa kasih dan sayang. Sungguh, pada yang demikian itu benar-benar terdapat tanda-tanda (kebesaran Allah) bagi kaum yang berpikir.';

    protected $fillable = [
        'slug', 'theme', 'timezone',
        'groom_name', 'groom_full_name', 'groom_parents', 'groom_photo',
        'bride_name', 'bride_full_name', 'bride_parents', 'bride_photo',
        'quote_title', 'quote_text',
        'akad_date', 'akad_time', 'akad_venue', 'akad_address', 'akad_maps_url',
        'resepsi_date', 'resepsi_time', 'resepsi_venue', 'resepsi_address', 'resepsi_maps_url',
        'cover_image', 'gallery_images', 'audio_file',
        'bank_accounts',
        'is_active',
    ];

    protected $attributes = [
        'theme' => 'classic-islamic',
        'timezone' => self::DEFAULT_TIMEZONE,
        'quote_title' => self::DEFAULT_QUOTE_TITLE,
        'quote_text' => self::DEFAULT_QUOTE_TEXT,
        'is_active' => true,
    ];

    protected function casts(): array
    {
        return [
            'akad_date' => 'date',
            'resepsi_date' => 'date',
            'gallery_images' => 'array',
            'bank_accounts' => 'array',
            'is_active' => 'boolean',
        ];
    }

    /** Kolom yang menyimpan path file di disk "public". */
    protected const SINGLE_MEDIA_FIELDS = ['cover_image', 'groom_photo', 'bride_photo', 'audio_file'];

    protected static function booted(): void
    {
        // Hapus file lama yang sudah diganti/dihapus dari form (hemat storage).
        static::updated(function (self $invitation) {
            $orphans = array_diff($invitation->mediaPaths(original: true), $invitation->mediaPaths());

            if ($orphans) {
                Storage::disk('public')->delete(array_values($orphans));
            }
        });

        static::deleted(function (self $invitation) {
            Storage::disk('public')->delete($invitation->mediaPaths());
        });
    }

    // ------------------------------------------------------------------
    // Relasi
    // ------------------------------------------------------------------

    public function rsvps(): HasMany
    {
        return $this->hasMany(InvitationRsvp::class);
    }

    // ------------------------------------------------------------------
    // Link undangan
    // ------------------------------------------------------------------

    /** Link undangan, opsional dengan nama tamu: /u/raka-nadya?to=Nama+Tamu */
    public function guestUrl(?string $guestName = null): string
    {
        $url = route('invitations.show', ['slug' => $this->slug]);
        $guestName = trim((string) $guestName);

        return $guestName === '' ? $url : $url . '?to=' . urlencode($guestName);
    }

    /** Template pesan WhatsApp untuk menyebar undangan. */
    public function whatsappMessage(?string $guestName, string $url): string
    {
        $to = filled($guestName) ? $guestName : 'Bapak/Ibu/Saudara/i';
        $akad = $this->eventStart('akad');

        $lines = [
            "Assalamu'alaikum Warahmatullahi Wabarakatuh",
            '',
            'Kepada Yth.',
            "*{$to}*",
            '',
            'Dengan memohon rahmat dan ridho Allah SWT, tanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami:',
            '',
            "*{$this->couple_names}*",
            $akad ? $akad->translatedFormat('l, d F Y') : null,
            '',
            'Info lengkap acara dapat dilihat melalui tautan berikut:',
            $url,
            '',
            'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.',
            '',
            "Wassalamu'alaikum Warahmatullahi Wabarakatuh",
            '',
            'Kami yang berbahagia,',
            $this->couple_names,
        ];

        return implode("\n", array_filter($lines, fn ($line) => $line !== null));
    }

    /** Link "Kirim via WhatsApp". Jika nomor tamu diisi, langsung ke chat tamu tsb. */
    public function whatsappShareUrl(?string $guestName = null, ?string $phone = null): string
    {
        $url = $this->guestUrl($guestName);
        $number = self::normalizePhone($phone);

        return 'https://wa.me/' . ($number ?? '') . '?text=' . rawurlencode($this->whatsappMessage($guestName, $url));
    }

    /** 0812-3456-789 / +62 812 3456 789 => 628123456789 */
    public static function normalizePhone(?string $phone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);

        if ($digits === '' || strlen($digits) < 8) {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62' . $digits;
        }

        return $digits;
    }

    // ------------------------------------------------------------------
    // Waktu acara
    // ------------------------------------------------------------------

    /** Waktu mulai acara ("akad" / "resepsi") sesuai zona waktu undangan. */
    public function eventStart(string $type): ?Carbon
    {
        $date = $this->getAttribute("{$type}_date");

        if (! $date) {
            return null;
        }

        $time = $this->getAttribute("{$type}_time") ?: '08:00:00';

        return Carbon::parse($date->format('Y-m-d') . ' ' . $time, $this->timezone ?: self::DEFAULT_TIMEZONE)
            ->locale('id');
    }

    /** Perkiraan waktu selesai rangkaian acara terakhir. */
    public function eventEnd(): ?Carbon
    {
        return collect(array_keys(self::EVENT_DURATION_HOURS))
            ->map(fn (string $type) => $this->eventStart($type)?->copy()->addHours(self::EVENT_DURATION_HOURS[$type]))
            ->filter()
            ->sortBy(fn (Carbon $date) => $date->getTimestamp())
            ->last();
    }

    public function googleCalendarUrl(string $type): ?string
    {
        $start = $this->eventStart($type);

        if (! $start) {
            return null;
        }

        $end = $start->copy()->addHours(self::EVENT_DURATION_HOURS[$type] ?? 2);
        $label = $type === 'akad' ? 'Akad Nikah' : 'Resepsi Pernikahan';
        $location = collect([$this->getAttribute("{$type}_venue"), $this->getAttribute("{$type}_address")])
            ->filter()
            ->implode(', ');

        return 'https://calendar.google.com/calendar/render?' . http_build_query([
            'action' => 'TEMPLATE',
            'text' => "{$label} {$this->couple_names}",
            'dates' => $start->copy()->utc()->format('Ymd\THis\Z') . '/' . $end->copy()->utc()->format('Ymd\THis\Z'),
            'details' => "Undangan pernikahan {$this->couple_names}.\n{$this->public_url}",
            'location' => $location,
            'ctz' => $this->timezone ?: self::DEFAULT_TIMEZONE,
        ], '', '&', PHP_QUERY_RFC3986);
    }

    public function mapsUrl(string $type): ?string
    {
        $custom = $this->getAttribute("{$type}_maps_url");

        if (filled($custom)) {
            return $custom;
        }

        $query = collect([$this->getAttribute("{$type}_venue"), $this->getAttribute("{$type}_address")])
            ->filter()
            ->implode(', ');

        return $query === '' ? null : 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($query);
    }

    // ------------------------------------------------------------------
    // Accessors
    // ------------------------------------------------------------------

    protected function coupleNames(): Attribute
    {
        return Attribute::get(fn () => trim("{$this->groom_name} & {$this->bride_name}"));
    }

    protected function publicUrl(): Attribute
    {
        return Attribute::get(fn () => $this->guestUrl());
    }

    protected function timezoneLabel(): Attribute
    {
        return Attribute::get(fn () => self::TIMEZONES[$this->timezone] ?? 'WITA');
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn () => self::mediaUrl($this->cover_image));
    }

    protected function groomPhotoUrl(): Attribute
    {
        return Attribute::get(fn () => self::mediaUrl($this->groom_photo));
    }

    protected function bridePhotoUrl(): Attribute
    {
        return Attribute::get(fn () => self::mediaUrl($this->bride_photo));
    }

    protected function audioUrl(): Attribute
    {
        return Attribute::get(fn () => self::mediaUrl($this->audio_file));
    }

    protected function galleryUrls(): Attribute
    {
        return Attribute::get(fn () => collect($this->gallery_images ?? [])
            ->map(fn ($path) => self::mediaUrl(is_string($path) ? $path : null))
            ->filter()
            ->values()
            ->all());
    }

    // ------------------------------------------------------------------
    // Helpers
    // ------------------------------------------------------------------

    /** Ubah path storage menjadi URL publik (URL eksternal dibiarkan apa adanya). */
    public static function mediaUrl(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    /** Semua path file lokal milik undangan ini (untuk pembersihan file). */
    public function mediaPaths(bool $original = false): array
    {
        $get = fn (string $field) => $original ? $this->getOriginal($field) : $this->getAttribute($field);

        return collect(self::SINGLE_MEDIA_FIELDS)
            ->map($get)
            ->merge($get('gallery_images') ?? [])
            ->filter(fn ($path) => is_string($path) && $path !== '' && ! Str::startsWith($path, ['http://', 'https://', '//']))
            ->unique()
            ->values()
            ->all();
    }
}
