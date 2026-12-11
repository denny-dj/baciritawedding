<?php

namespace App\Rules;

use App\Support\BookingSlot;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;
use Throwable;

/**
 * Fitur 1 — Validasi kuota tanggal (maks. 2 klien aktif per tanggal).
 *
 * Pemakaian di HomeController::storeInquiry (cukup tambah 1 item di array rules):
 *     'preferred_date' => ['required', 'date', new \App\Rules\DateHasAvailableSlot()],
 *
 * Saat mengedit inquiry yang sudah ada (mis. di CMS), kirim id-nya agar tidak dihitung dua kali:
 *     new DateHasAvailableSlot(ignoreInquiryId: $record->id)
 */
class DateHasAvailableSlot implements ValidationRule
{
    public function __construct(protected ?int $ignoreInquiryId = null)
    {
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        try {
            $date = Carbon::parse($value)->startOfDay();
        } catch (Throwable) {
            return; // format tanggal divalidasi oleh rule 'date'
        }

        if (! BookingSlot::isAvailable($date, $this->ignoreInquiryId)) {
            $fail('Tanggal ' . $date->locale('id')->translatedFormat('d F Y') . ' sudah penuh (maksimal '
                . BookingSlot::maxSlots() . ' acara per hari). Silakan pilih tanggal lain.');
        }
    }
}
