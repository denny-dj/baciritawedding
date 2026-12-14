<?php

namespace App\Support;

use App\Models\Inquiry;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Export "Data Follow-Up Klien" ke CSV siap Excel.
 *
 * - BOM UTF-8 (\xEF\xBB\xBF) agar huruf/emoji tampil benar di Microsoft Excel.
 * - Pemisah kolom titik koma (;) — standar Excel dengan pengaturan regional Indonesia,
 *   sama seperti export lama di App\Filament\Actions\InquiryExportActions.
 * - Kolom yang tidak ada di tabel inquiries (Email, Perkiraan Tamu) diisi aman:
 *   Email kosong, Perkiraan Tamu diambil dari kolom guest_* bila ada, atau estimasi tamu paket.
 */
class FollowUpCsvExport
{
    public const DELIMITER = ';';

    public const HEADERS = [
        'No',
        'Nama Pasangan',
        'No WhatsApp',
        'Email',
        'Tanggal Acara',
        'Paket Diminati',
        'Perkiraan Tamu',
        'Status',
        'Batas Soft-Hold',
        'Catatan',
        'Tanggal Masuk',
    ];

    public static function download(iterable $records, string $suffix = 'semua'): ?StreamedResponse
    {
        $records = new EloquentCollection(collect($records)->all());

        if ($records->isEmpty()) {
            Notification::make()->title('Tidak ada data untuk diunduh')->warning()->send();

            return null;
        }

        $records->loadMissing('package');

        $rows = $records->values()->map(fn (Inquiry $record, int $index) => static::row($record, $index + 1));
        $filename = 'follow-up-klien-bacirita-' . $suffix . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, self::HEADERS, self::DELIMITER);

            foreach ($rows as $row) {
                fputcsv($out, $row, self::DELIMITER);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** @return array<int, string> */
    public static function row(Inquiry $record, int $number): array
    {
        $attr = fn (string $key) => AdminDashboard::attr($record, $key);

        $email = $attr('email') ?? $attr('client_email') ?? '';
        $guests = $attr('guest_count') ?? $attr('guest_estimate') ?? $attr('guests') ?? ($record->package?->guest_estimate ?? '');

        $notes = trim((string) $attr('message'));
        $adminNote = trim((string) $attr('admin_note'));
        if ($adminNote !== '') {
            $notes = trim($notes . ($notes !== '' ? ' | ' : '') . 'Catatan admin: ' . $adminNote);
        }

        $status = (string) $record->status;
        $holdText = AdminDashboard::holdRemainingText($record);

        return [
            (string) $number,
            (string) $record->couple_name,
            // Format "+62 8xxx" → dibaca Excel sebagai teks (tidak berubah jadi 6,28E+12 / nol depan hilang)
            static::phoneForExcel($record->whatsapp),
            (string) $email,
            AdminDashboard::dateId($attr('preferred_date'), 'd/m/Y (l)'),
            (string) ($record->package?->name ?? ''),
            (string) $guests,
            AdminDashboard::STATUS_LABELS[$status] ?? $status,
            $attr('hold_expires_at')
                ? AdminDashboard::dateId($attr('hold_expires_at'), 'd/m/Y H:i') . ($holdText ? " ({$holdText})" : '')
                : '-',
            preg_replace('/\s+/', ' ', $notes),
            AdminDashboard::dateId($attr('created_at'), 'd/m/Y H:i'),
        ];
    }

    public static function phoneForExcel(?string $raw): string
    {
        $number = AdminDashboard::waNumber($raw);

        if ($number === '') {
            return '';
        }

        return str_starts_with($number, '62') ? '+62 ' . substr($number, 2) : '+' . $number;
    }
}
