<?php

namespace App\Http\Controllers;

use App\Rules\DateHasAvailableSlot;
use App\Support\Bacirita;
use App\Support\BookingSlot;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

/**
 * Fitur 1 & 8 — Kalender ketersediaan (kuota 2 klien/tanggal) + Soft-Hold dengan modal konfirmasi.
 * Controller BARU: HomeController lama tidak diubah.
 */
class BookingController extends Controller
{
    /** GET /booking/availability?month=2027-01 */
    public function availability(Request $request): JsonResponse
    {
        $month = (string) $request->query('month', now()->format('Y-m'));

        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $month = now()->format('Y-m');
        }

        // Batasi rentang: bulan lalu s.d. 36 bulan ke depan.
        $target = Carbon::createFromFormat('!Y-m', $month);
        $min = now()->startOfMonth()->subMonth();
        $max = now()->startOfMonth()->addMonths(36);
        if ($target->lt($min) || $target->gt($max)) {
            return response()->json(['message' => 'Bulan di luar jangkauan kalender.'], 422);
        }

        return response()
            ->json(BookingSlot::month($month))
            ->header('Cache-Control', 'no-store');
    }

    /** POST /booking/soft-hold */
    public function softHold(Request $request): JsonResponse|RedirectResponse
    {
        // Honeypot anti-spam.
        if ($request->filled('website')) {
            return $request->expectsJson()
                ? response()->json(['message' => 'Terima kasih.'], 202)
                : back();
        }

        $minDate = BookingSlot::minDate()->toDateString();

        $data = $request->validate([
            'couple_name' => ['required', 'string', 'min:3', 'max:150'],
            'whatsapp' => ['required', 'string', 'max:25', 'regex:/^[0-9+\-\s().]{8,25}$/'],
            'preferred_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:' . $minDate, new DateHasAvailableSlot()],
            'package' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
        ], [
            'couple_name.required' => 'Nama pasangan wajib diisi.',
            'couple_name.min' => 'Nama pasangan minimal 3 karakter.',
            'whatsapp.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp.regex' => 'Format nomor WhatsApp tidak valid.',
            'preferred_date.required' => 'Silakan pilih tanggal di kalender.',
            'preferred_date.date_format' => 'Format tanggal tidak valid.',
            'preferred_date.after_or_equal' => 'Tanggal paling cepat yang bisa di-hold adalah ' . Carbon::parse($minDate)->locale('id')->translatedFormat('d F Y') . '.',
            'message.max' => 'Catatan maksimal 1.000 karakter.',
        ]);

        $date = Carbon::parse($data['preferred_date'])->startOfDay();

        try {
            // Kunci per tanggal agar 2 orang yang submit bersamaan tidak sama-sama lolos kuota.
            $summary = $this->withDateLock($date->toDateString(), function () use ($data, $date) {
                if (! BookingSlot::isAvailable($date)) {
                    throw ValidationException::withMessages([
                        'preferred_date' => 'Maaf, tanggal ini baru saja penuh. Silakan pilih tanggal lain.',
                    ]);
                }

                [$inquiry, $packageName] = $this->createInquiry($data, $date);

                return BookingSlot::holdSummary($inquiry, $packageName);
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (LockTimeoutException) {
            return $this->fail($request, 'Sistem sedang memproses permintaan lain untuk tanggal ini. Silakan coba lagi.', 429);
        } catch (Throwable $e) {
            report($e);

            return $this->fail($request, 'Gagal menyimpan soft-hold. Silakan coba lagi atau hubungi admin via WhatsApp.', 500);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Alhamdulillah, tanggal berhasil di-hold.',
                'hold' => $summary,
            ], 201);
        }

        session()->flash('bw_hold', $summary);

        return redirect()->to(url()->previous() . '#kalender');
    }

    // ------------------------------------------------------------------

    /** @return array{0: object, 1: ?string} */
    protected function createInquiry(array $data, Carbon $date): array
    {
        $cols = Schema::getColumnListing('inquiries');
        $packageName = null;
        $packageId = null;

        if (filled($data['package'] ?? null)) {
            $package = collect(Bacirita::packages())
                ->first(fn (array $p) => (string) $p['id'] === (string) $data['package'] || $p['name'] === $data['package']);
            $packageName = $package['name'] ?? Str::limit($data['package'], 150, '');
            $packageId = $package['id'] ?? null;
        }

        $values = [
            'couple_name' => Str::squish(strip_tags($data['couple_name'])),
            'whatsapp' => Bacirita::normalizePhone($data['whatsapp']) ?? $data['whatsapp'],
            'preferred_date' => $date->toDateString(),
            'package' => $packageName,
            'package_id' => $packageId,
            'status' => config('bacirita.booking.status_soft_hold', 'soft_hold'),
            'hold_expires_at' => now()->addHours(BookingSlot::holdHours()),
            'message' => filled($data['message'] ?? null) ? trim(strip_tags($data['message'])) : null,
        ];

        // Hanya isi kolom yang benar-benar ada di tabel inquiries (struktur lama tidak diubah).
        $values = array_intersect_key($values, array_flip($cols));

        if (class_exists(\App\Models\Inquiry::class)) {
            $inquiry = new \App\Models\Inquiry();
            $inquiry->forceFill($values)->save(); // event/observer model lama tetap berjalan

            return [$inquiry, $packageName];
        }

        if (in_array('created_at', $cols, true)) {
            $values['created_at'] = $values['updated_at'] = now();
        }
        $id = DB::table('inquiries')->insertGetId($values);

        return [(object) ($values + ['id' => $id]), $packageName];
    }

    protected function withDateLock(string $date, callable $callback): mixed
    {
        try {
            $lock = Cache::lock('bw-booking-' . $date, 10);
        } catch (Throwable) {
            return DB::transaction($callback); // driver cache tanpa dukungan lock
        }

        return $lock->block(5, fn () => DB::transaction($callback));
    }

    protected function fail(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        return $request->expectsJson()
            ? response()->json(['message' => $message], $status)
            : back()->withInput()->withErrors(['preferred_date' => $message]);
    }
}
