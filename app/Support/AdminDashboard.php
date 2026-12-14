<?php

namespace App\Support;

use App\Models\Inquiry;
use App\Models\Schedule;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

/**
 * Helper data untuk Dashboard Admin (widget statistik, antrean follow-up, kuota harian).
 *
 * Semua query defensif: memakai Schema::hasTable / kolom yang benar-benar ada,
 * sehingga tidak error walau struktur tabel berbeda. TIDAK mengubah struktur database.
 */
class AdminDashboard
{
    /** Status inquiry yang perlu ditindaklanjuti admin. */
    public const FOLLOW_UP_STATUSES = ['new', 'soft_hold'];

    public const STATUS_LABELS = [
        'new' => 'Baru',
        'contacted' => 'Sudah Dihubungi',
        'soft_hold' => 'Soft-Hold',
        'confirmed' => 'Confirmed',
        'cancelled' => 'Batal',
    ];

    /** Urutan "berat" status jadwal (dipakai saat sinkron kalender). */
    protected const SCHEDULE_RANK = ['available' => 0, 'limited' => 1, 'booked' => 2];

    protected static array $columnCache = [];

    // ------------------------------------------------------------------
    // Skema (defensif)
    // ------------------------------------------------------------------

    public static function columns(string $table): array
    {
        if (! array_key_exists($table, self::$columnCache)) {
            try {
                self::$columnCache[$table] = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];
            } catch (Throwable) {
                self::$columnCache[$table] = [];
            }
        }

        return self::$columnCache[$table];
    }

    public static function hasColumn(string $table, string $column): bool
    {
        return in_array($column, self::columns($table), true);
    }

    public static function hasTable(string $table): bool
    {
        return self::columns($table) !== [];
    }

    /** Nilai atribut tanpa memicu error walau kolom tidak ada (aman untuk Model::shouldBeStrict()). */
    public static function attr(?Model $model, string $key): mixed
    {
        if (! $model) {
            return null;
        }

        $attributes = $model->getAttributes();

        return array_key_exists($key, $attributes) ? $model->getAttribute($key) : null;
    }

    // ------------------------------------------------------------------
    // Inquiry
    // ------------------------------------------------------------------

    /** Scope: soft-hold yang masa berlakunya belum habis (atau tanpa batas waktu). */
    public static function whereHoldActive(Builder $query): Builder
    {
        $query->where('status', 'soft_hold');

        if (self::hasColumn('inquiries', 'hold_expires_at')) {
            $query->where(fn (Builder $q) => $q->whereNull('hold_expires_at')->orWhere('hold_expires_at', '>', now()));
        }

        return $query;
    }

    /** Scope: inquiry "new" ATAU soft-hold aktif. */
    public static function wherePendingFollowUp(Builder $query): Builder
    {
        return $query->where(function (Builder $q) {
            $q->where('status', 'new')
                ->orWhere(fn (Builder $q) => self::whereHoldActive($q));
        });
    }

    public static function pendingFollowUpCount(): int
    {
        if (! self::hasColumn('inquiries', 'status')) {
            return 0;
        }

        try {
            return self::wherePendingFollowUp(Inquiry::query())->count();
        } catch (Throwable) {
            return 0;
        }
    }

    /** Teks sisa waktu soft-hold, mis. "2 hari 5 jam", "3 jam 20 mnt", "Kedaluwarsa", atau null. */
    public static function holdRemainingText(Inquiry $record): ?string
    {
        $expires = self::attr($record, 'hold_expires_at');

        if ($record->status !== 'soft_hold' || ! $expires) {
            return null;
        }

        $expires = Carbon::parse($expires);

        if ($expires->isPast()) {
            return 'Kedaluwarsa';
        }

        $minutes = (int) now()->diffInMinutes($expires, true);
        $days = intdiv($minutes, 1440);
        $hours = intdiv($minutes % 1440, 60);
        $mins = $minutes % 60;

        return match (true) {
            $days > 0 => "{$days} hari {$hours} jam",
            $hours > 0 => "{$hours} jam {$mins} mnt",
            default => "{$mins} mnt",
        };
    }

    public static function holdIsUrgent(Inquiry $record): bool
    {
        $expires = self::attr($record, 'hold_expires_at');

        return $record->status === 'soft_hold'
            && $expires
            && Carbon::parse($expires)->isFuture()
            && Carbon::parse($expires)->lte(now()->addHours(24));
    }

    public static function dateId(mixed $value, string $format = 'l, d F Y'): string
    {
        if (blank($value)) {
            return '';
        }

        try {
            return Carbon::parse($value)->locale('id')->translatedFormat($format);
        } catch (Throwable) {
            return (string) $value;
        }
    }

    // ------------------------------------------------------------------
    // WhatsApp
    // ------------------------------------------------------------------

    /** 08xx / 8xx / +62xx / 62xx → 628xx */
    public static function waNumber(?string $raw): string
    {
        $number = preg_replace('/\D+/', '', (string) $raw);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62' . $number;
        }

        return $number;
    }

    public static function waFollowUpUrl(Inquiry $record): string
    {
        $date = self::dateId(self::attr($record, 'preferred_date'));
        $package = $record->package?->name;

        $lines = array_filter([
            "Assalamu'alaikum Kak {$record->couple_name},",
            '',
            'Perkenalkan, kami dari *Bacirita Wedding*. Terima kasih sudah mempercayakan rencana pernikahan Kakak kepada kami.',
            $date ? "Kami ingin menindaklanjuti permintaan Kakak untuk tanggal *{$date}*" . ($package ? " dengan paket *{$package}*." : '.') : null,
            '',
            'Apakah Kakak berkenan kami jadwalkan sesi konsultasi singkat untuk membahas konsep dan detail acara?',
            '',
            'Salam hangat,',
            'Tim Bacirita Wedding',
        ], fn ($line) => $line !== null);

        return 'https://wa.me/' . self::waNumber($record->whatsapp) . '?text=' . rawurlencode(implode("\n", $lines));
    }

    // ------------------------------------------------------------------
    // Kuota harian
    // ------------------------------------------------------------------

    public static function maxSlots(): int
    {
        return max(1, (int) config('bacirita.booking.max_slots', 2));
    }

    /**
     * Kuota per tanggal dalam rentang.
     *
     * Terisi = MAX( jumlah inquiry confirmed + soft-hold aktif , status kalender manual )
     *   - kalender "booked" (atau full/penuh/blocked/closed/libur) = penuh
     *   - kalender "limited" = minimal 1 slot terisi
     * Memakai MAX (bukan dijumlah) agar baris kalender hasil "Konfirmasi" tidak terhitung dua kali.
     *
     * @return array<string, array{count:int, names:array<int,string>, blocked:bool}>
     */
    public static function quotaBetween(CarbonInterface $from, CarbonInterface $to): array
    {
        $from = Carbon::parse($from)->startOfDay();
        $to = Carbon::parse($to)->startOfDay();
        $max = self::maxSlots();
        $days = [];

        // 1) Inquiry aktif
        if (self::hasColumn('inquiries', 'preferred_date') && self::hasColumn('inquiries', 'status')) {
            $rows = Inquiry::query()
                ->where('preferred_date', '>=', $from->toDateString())
                ->where('preferred_date', '<', $to->copy()->addDay()->toDateString())
                ->where(function (Builder $q) {
                    $q->where('status', 'confirmed')->orWhere(fn (Builder $q) => self::whereHoldActive($q));
                })
                ->orderBy('preferred_date')
                ->get(['id', 'couple_name', 'preferred_date', 'status']);

            foreach ($rows as $row) {
                $key = Carbon::parse($row->preferred_date)->toDateString();
                $days[$key] ??= ['count' => 0, 'names' => [], 'blocked' => false];
                $days[$key]['count']++;
                $days[$key]['names'][] = $row->couple_name . ($row->status === 'soft_hold' ? ' (hold)' : '');
            }
        }

        // 2) Kalender manual (tabel schedules)
        if (self::hasColumn('schedules', 'event_date')) {
            $hasStatus = self::hasColumn('schedules', 'status');
            $full = array_merge(['booked'], array_map('strtolower', (array) config('bacirita.booking.schedule_full_statuses', [])));

            $schedules = Schedule::query()
                ->where('event_date', '>=', $from->toDateString())
                ->where('event_date', '<', $to->copy()->addDay()->toDateString())
                ->get();

            foreach ($schedules as $schedule) {
                $status = $hasStatus ? strtolower((string) $schedule->status) : '';
                $implied = in_array($status, $full, true) ? $max : ($status === 'limited' ? 1 : 0);

                if ($implied === 0) {
                    continue;
                }

                $key = Carbon::parse($schedule->event_date)->toDateString();
                $days[$key] ??= ['count' => 0, 'names' => [], 'blocked' => false];

                if ($implied > $days[$key]['count']) {
                    $days[$key]['count'] = $implied;
                    $days[$key]['blocked'] = true;
                }
            }
        }

        foreach ($days as $key => $day) {
            $days[$key]['count'] = min($day['count'], $max);
        }

        ksort($days);

        return $days;
    }

    public static function quotaOn(CarbonInterface|string $date): array
    {
        $day = Carbon::parse($date)->startOfDay();

        return self::quotaBetween($day, $day->copy())[$day->toDateString()] ?? ['count' => 0, 'names' => [], 'blocked' => false];
    }

    /** Jumlah inquiry aktif lain pada tanggal yang sama (untuk cek sebelum konfirmasi). */
    public static function activeInquiriesOn(CarbonInterface|string $date, ?int $ignoreId = null): int
    {
        $day = Carbon::parse($date)->toDateString();

        return Inquiry::query()
            ->whereDate('preferred_date', $day)
            ->when($ignoreId, fn (Builder $q) => $q->whereKeyNot($ignoreId))
            ->where(function (Builder $q) {
                $q->where('status', 'confirmed')->orWhere(fn (Builder $q) => self::whereHoldActive($q));
            })
            ->count();
    }

    public static function quotaLabel(int $count): string
    {
        $max = self::maxSlots();

        return match (true) {
            $count >= $max => "{$max}/{$max} Penuh",
            $count === 0 => 'Kosong',
            default => "{$count}/{$max} Terisi",
        };
    }

    // ------------------------------------------------------------------
    // Sinkronisasi kalender (tabel schedules) — melanjutkan logika lama InquiryResource
    // ------------------------------------------------------------------

    /** Setelah inquiry dikonfirmasi: tandai tanggal Limited (1 slot) atau Booked (penuh) di kalender publik. */
    public static function syncScheduleAfterConfirm(Inquiry $record): void
    {
        if (! self::hasColumn('schedules', 'event_date') || ! $record->preferred_date) {
            return;
        }

        $date = Carbon::parse($record->preferred_date)->toDateString();
        $count = self::activeInquiriesOn($date);
        $newStatus = $count >= self::maxSlots() ? 'booked' : 'limited';

        $schedule = Schedule::query()->whereDate('event_date', $date)->first();
        $note = "Klien: {$record->couple_name} ({$record->whatsapp})"
            . ($record->package ? " — Paket {$record->package->name}" : '');

        if (! $schedule) {
            Schedule::create(array_filter([
                'event_date' => $date,
                'status' => $newStatus,
                'is_published' => self::hasColumn('schedules', 'is_published') ? true : null,
                'internal_note' => self::hasColumn('schedules', 'internal_note') ? $note : null,
            ], fn ($value) => $value !== null));

            return;
        }

        $current = (string) $schedule->status;
        $updates = [];

        // Jangan pernah menurunkan status yang diset manual (mis. booked → limited)
        if ((self::SCHEDULE_RANK[$newStatus] ?? 0) > (self::SCHEDULE_RANK[$current] ?? 0)) {
            $updates['status'] = $newStatus;
        }

        if (self::hasColumn('schedules', 'internal_note') && ! Str::contains((string) $schedule->internal_note, $record->couple_name)) {
            $updates['internal_note'] = trim($schedule->internal_note . "\n" . $note);
        }

        if ($updates) {
            $schedule->update($updates);
        }
    }

    /**
     * Setelah inquiry dibatalkan: jika baris kalender dibuat oleh konfirmasi klien ini
     * (nama klien ada di catatan internal), hitung ulang statusnya.
     */
    public static function syncScheduleAfterCancel(Inquiry $record): void
    {
        if (! self::hasColumn('schedules', 'event_date') || ! self::hasColumn('schedules', 'internal_note') || ! $record->preferred_date) {
            return;
        }

        $date = Carbon::parse($record->preferred_date)->toDateString();
        $schedule = Schedule::query()->whereDate('event_date', $date)->first();

        if (! $schedule || ! Str::contains((string) $schedule->internal_note, $record->couple_name)) {
            return;
        }

        $count = self::activeInquiriesOn($date);
        $status = match (true) {
            $count >= self::maxSlots() => 'booked',
            $count > 0 => 'limited',
            default => 'available',
        };

        $note = collect(preg_split('/\r?\n/', (string) $schedule->internal_note))
            ->reject(fn ($line) => Str::contains($line, $record->couple_name))
            ->implode("\n");

        $schedule->update(['status' => $status, 'internal_note' => $note !== '' ? $note : null]);
    }
}
