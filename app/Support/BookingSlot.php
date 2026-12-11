<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Fitur 1 — Kuota maksimal klien per tanggal (default 2).
 *
 * Booking AKTIF =
 *   inquiries.status = confirmed
 *   ATAU inquiries.status = soft_hold DAN hold_expires_at belum lewat (atau kosong)
 *   (+ baris schedules manual, lihat config/bacirita.php)
 *
 * Status tanggal: 0 aktif = available, 1 = limited (1 slot tersisa), >= max = booked (penuh).
 */
class BookingSlot
{
    public const AVAILABLE = 'available';
    public const LIMITED = 'limited';
    public const BOOKED = 'booked';

    protected static array $columns = [];

    public static function maxSlots(): int
    {
        return max(1, (int) config('bacirita.booking.max_slots', 2));
    }

    public static function holdHours(): int
    {
        return max(1, (int) config('bacirita.booking.hold_hours', 72));
    }

    public static function minDate(): Carbon
    {
        return now()->startOfDay()->addDays(max(0, (int) config('bacirita.booking.min_days_ahead', 1)));
    }

    public static function statusFor(int $count): string
    {
        return match (true) {
            $count >= self::maxSlots() => self::BOOKED,
            $count > 0 => self::LIMITED,
            default => self::AVAILABLE,
        };
    }

    public static function statusLabel(string $status, int $remaining): string
    {
        return match ($status) {
            self::BOOKED => 'Booked / Penuh',
            self::LIMITED => "Limited — {$remaining} slot tersisa",
            default => 'Tersedia',
        };
    }

    /** Jumlah booking aktif pada satu tanggal. */
    public static function countOn(CarbonInterface|string $date, ?int $ignoreInquiryId = null): int
    {
        $day = Carbon::parse($date)->startOfDay();

        return self::countsBetween($day, $day->copy(), $ignoreInquiryId)[$day->toDateString()] ?? 0;
    }

    public static function remaining(CarbonInterface|string $date, ?int $ignoreInquiryId = null): int
    {
        return max(0, self::maxSlots() - self::countOn($date, $ignoreInquiryId));
    }

    public static function isAvailable(CarbonInterface|string $date, ?int $ignoreInquiryId = null): bool
    {
        return self::remaining($date, $ignoreInquiryId) > 0;
    }

    /**
     * Hitung booking aktif per tanggal dalam rentang.
     *
     * @return array<string,int>  ['2027-01-09' => 2, ...] (hanya tanggal yang ada booking)
     */
    public static function countsBetween(CarbonInterface $from, CarbonInterface $to, ?int $ignoreInquiryId = null): array
    {
        // Batas: >= tanggal awal  &  < (tanggal akhir + 1 hari) → aman untuk kolom DATE maupun DATETIME di MySQL/SQLite.
        $from = Carbon::parse($from)->startOfDay();
        $to = Carbon::parse($to)->startOfDay();
        $counts = [];

        // ---------- 1) inquiries ----------
        $cols = self::columns('inquiries');
        if (in_array('preferred_date', $cols, true) && in_array('status', $cols, true)) {
            $soft = (string) config('bacirita.booking.status_soft_hold', 'soft_hold');
            $confirmed = (string) config('bacirita.booking.status_confirmed', 'confirmed');
            $hasExpiry = in_array('hold_expires_at', $cols, true);

            $dates = DB::table('inquiries')
                ->where('preferred_date', '>=', $from->toDateString())
                ->where('preferred_date', '<', $to->copy()->addDay()->toDateString())
                ->when(in_array('deleted_at', $cols, true), fn ($q) => $q->whereNull('deleted_at'))
                ->when($ignoreInquiryId, fn ($q) => $q->where('id', '!=', $ignoreInquiryId))
                ->where(function ($q) use ($soft, $confirmed, $hasExpiry) {
                    $q->where('status', $confirmed)
                        ->orWhere(function ($q) use ($soft, $hasExpiry) {
                            $q->where('status', $soft);
                            if ($hasExpiry) {
                                $q->where(fn ($q) => $q->whereNull('hold_expires_at')->orWhere('hold_expires_at', '>', now()));
                            }
                        });
                })
                ->pluck('preferred_date');

            foreach ($dates as $date) {
                $key = substr((string) $date, 0, 10);
                $counts[$key] = ($counts[$key] ?? 0) + 1;
            }
        }

        // ---------- 2) schedules (opsional, entri manual admin) ----------
        if (config('bacirita.booking.count_schedules', true)) {
            foreach (self::scheduleCounts($from, $to) as $key => $value) {
                $counts[$key] = $value === PHP_INT_MAX
                    ? max(self::maxSlots(), $counts[$key] ?? 0)
                    : ($counts[$key] ?? 0) + $value;
            }
        }

        ksort($counts);

        return $counts;
    }

    /** Data satu bulan untuk kalender (endpoint JSON). */
    public static function month(string $ym): array
    {
        $start = Carbon::createFromFormat('!Y-m', $ym)->startOfMonth();
        $end = $start->copy()->endOfMonth();
        $max = self::maxSlots();

        $days = [];
        foreach (self::countsBetween($start, $end) as $date => $count) {
            $count = min($count, $max);
            $remaining = max(0, $max - $count);
            $status = self::statusFor($count);
            $days[$date] = [
                'count' => $count,
                'remaining' => $remaining,
                'status' => $status,
                'label' => self::statusLabel($status, $remaining),
            ];
        }

        return [
            'month' => $start->format('Y-m'),
            'max_slots' => $max,
            'min_date' => self::minDate()->toDateString(),
            'days' => (object) $days,
        ];
    }

    // ------------------------------------------------------------------
    // Ringkasan soft-hold (Fitur 8)
    // ------------------------------------------------------------------

    /**
     * Ringkasan untuk modal konfirmasi. $inquiry = model Inquiry / object / array
     * dengan kolom couple_name, preferred_date, hold_expires_at, package (opsional).
     */
    public static function holdSummary(object|array $inquiry, ?string $packageName = null): array
    {
        $get = fn (string $key) => is_array($inquiry) ? ($inquiry[$key] ?? null) : ($inquiry->{$key} ?? null);

        $date = Carbon::parse($get('preferred_date'))->locale('id');
        $expires = $get('hold_expires_at')
            ? Carbon::parse($get('hold_expires_at'))->locale('id')
            : now()->addHours(self::holdHours())->locale('id');

        if (! $packageName) {
            $package = $get('package');
            $packageName = is_object($package) ? ($package->name ?? $package->title ?? null) : (is_string($package) ? $package : null);
        }

        $tz = self::timezoneLabel();
        $couple = (string) $get('couple_name');
        $dateText = $date->translatedFormat('l, d F Y');
        $expiresText = $expires->translatedFormat('l, d F Y') . ' pukul ' . $expires->format('H.i') . ' ' . $tz;

        $lines = array_filter([
            "Assalamu'alaikum Admin Bacirita Wedding,",
            '',
            'Saya baru saja melakukan *Soft-Hold tanggal* melalui website:',
            "• Nama pasangan: *{$couple}*",
            "• Tanggal: *{$dateText}*",
            $packageName ? "• Paket: {$packageName}" : null,
            "• Batas soft-hold: {$expiresText}",
            '',
            'Mohon konfirmasi langkah selanjutnya. Jazakumullahu khairan.',
        ], fn ($line) => $line !== null);

        return [
            'couple_name' => $couple,
            'date' => $date->toDateString(),
            'date_text' => $dateText,
            'package' => $packageName,
            'expires_at' => $expires->toIso8601String(),
            'expires_text' => $expiresText,
            'hold_hours' => self::holdHours(),
            'remaining' => self::remaining($date),
            'max_slots' => self::maxSlots(),
            'wa_url' => Bacirita::waLink(implode("\n", $lines)),
        ];
    }

    /**
     * Pakai di HomeController::storeInquiry SEBELUM redirect agar modal konfirmasi tampil:
     *     \App\Support\BookingSlot::flashHold($inquiry);
     */
    public static function flashHold(object|array $inquiry, ?string $packageName = null): void
    {
        session()->flash('bw_hold', self::holdSummary($inquiry, $packageName));
    }

    public static function timezoneLabel(): string
    {
        return match (config('app.timezone')) {
            'Asia/Jakarta', 'Asia/Pontianak' => 'WIB',
            'Asia/Makassar' => 'WITA',
            'Asia/Jayapura' => 'WIT',
            default => (string) config('app.timezone'),
        };
    }

    // ------------------------------------------------------------------
    // Internal
    // ------------------------------------------------------------------

    /** @return array<string,int> PHP_INT_MAX = tanggal diblokir penuh oleh admin */
    protected static function scheduleCounts(Carbon $from, Carbon $to): array
    {
        $cols = self::columns('schedules');
        $dateCol = collect(['date', 'event_date', 'schedule_date', 'booked_date', 'booking_date', 'tanggal', 'start_date'])
            ->first(fn ($c) => in_array($c, $cols, true));

        if (! $dateCol) {
            return [];
        }

        $hasStatus = in_array('status', $cols, true);
        $hasExpiry = in_array('hold_expires_at', $cols, true);
        $ignored = array_map('strtolower', (array) config('bacirita.booking.schedule_ignored_statuses', []));
        $full = array_map('strtolower', (array) config('bacirita.booking.schedule_full_statuses', []));
        $soft = strtolower((string) config('bacirita.booking.status_soft_hold', 'soft_hold'));

        $rows = DB::table('schedules')
            ->where($dateCol, '>=', $from->toDateString())
            ->where($dateCol, '<', $to->copy()->addDay()->toDateString())
            // baris yang terhubung ke inquiry sudah dihitung di langkah 1
            ->when(in_array('inquiry_id', $cols, true), fn ($q) => $q->whereNull('inquiry_id'))
            ->when(in_array('deleted_at', $cols, true), fn ($q) => $q->whereNull('deleted_at'))
            ->get(array_values(array_filter([$dateCol, $hasStatus ? 'status' : null, $hasExpiry ? 'hold_expires_at' : null])));

        $counts = [];
        foreach ($rows as $row) {
            $key = substr((string) $row->{$dateCol}, 0, 10);
            $status = $hasStatus ? strtolower((string) $row->status) : '';

            if (($counts[$key] ?? 0) === PHP_INT_MAX || in_array($status, $ignored, true)) {
                continue;
            }

            if (in_array($status, $full, true)) {
                $counts[$key] = PHP_INT_MAX;
                continue;
            }

            if ($status === $soft && $hasExpiry && $row->hold_expires_at && Carbon::parse($row->hold_expires_at)->isPast()) {
                continue;
            }

            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        return $counts;
    }

    protected static function columns(string $table): array
    {
        if (! array_key_exists($table, self::$columns)) {
            self::$columns[$table] = Schema::hasTable($table) ? Schema::getColumnListing($table) : [];
        }

        return self::$columns[$table];
    }
}
