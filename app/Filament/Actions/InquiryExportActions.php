<?php

namespace App\Filament\Actions;

use App\Support\Bacirita;
use App\Support\SimpleXlsx;
use Filament\Actions as PageActions;
use Filament\Notifications\Notification;
use Filament\Tables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Fitur 2 — Export data pelanggan booking (Inquiry) ke Excel (.xlsx), CSV, dan PDF.
 *
 * Pasang di app/Filament/Resources/InquiryResource.php pada method table():
 *
 *     ->headerActions([
 *         ...\App\Filament\Actions\InquiryExportActions::headerActions(),
 *     ])
 *     ->bulkActions([
 *         Tables\Actions\BulkActionGroup::make([
 *             Tables\Actions\DeleteBulkAction::make(),               // (aksi lama tetap)
 *             ...\App\Filament\Actions\InquiryExportActions::bulkActions(),
 *         ]),
 *     ])
 *
 * - Header Action  : mengekspor SEMUA data sesuai filter/pencarian/urutan tabel yang sedang aktif.
 * - Bulk Action    : mengekspor baris yang dicentang saja.
 * - PDF            : memakai barryvdh/laravel-dompdf jika terpasang; jika belum, mengunduh file HTML siap cetak
 *                    (buka → Ctrl+P → Simpan sebagai PDF). Tidak ada error walau library belum dipasang.
 */
class InquiryExportActions
{
    /** Kolom export: atribut => judul kolom. */
    public const COLUMNS = [
        'couple_name' => 'Nama Pasangan',
        'whatsapp' => 'WhatsApp',
        'preferred_date' => 'Tanggal Acara',
        'package' => 'Paket',
        'status' => 'Status',
        'hold_expires_at' => 'Batas Soft-Hold',
        'message' => 'Pesan',
        'created_at' => 'Tanggal Masuk',
    ];

    public const STATUS_LABELS = [
        'new' => 'Baru',
        'pending' => 'Menunggu',
        'soft_hold' => 'Soft-Hold',
        'confirmed' => 'Terkonfirmasi',
        'cancelled' => 'Dibatalkan',
        'canceled' => 'Dibatalkan',
        'expired' => 'Kedaluwarsa',
        'done' => 'Selesai',
        'completed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];

    // ==================================================================
    // Header actions (semua data sesuai filter tabel)
    // ==================================================================

    /** @return array<int, Tables\Actions\ActionGroup> */
    public static function headerActions(): array
    {
        $query = function ($livewire): Builder {
            foreach (['getFilteredSortedTableQuery', 'getFilteredTableQuery', 'getTableQuery'] as $method) {
                if (method_exists($livewire, $method)) {
                    return $livewire->{$method}();
                }
            }

            return \App\Models\Inquiry::query();
        };

        return [
            Tables\Actions\ActionGroup::make([
                Tables\Actions\Action::make('exportXlsx')
                    ->label('Excel (.xlsx)')
                    ->icon('heroicon-o-table-cells')
                    ->action(fn ($livewire) => static::download('xlsx', $query($livewire)->get())),
                Tables\Actions\Action::make('exportCsv')
                    ->label('CSV (.csv)')
                    ->icon('heroicon-o-document-text')
                    ->action(fn ($livewire) => static::download('csv', $query($livewire)->get())),
                Tables\Actions\Action::make('exportPdf')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->action(fn ($livewire) => static::download('pdf', $query($livewire)->get())),
            ])
                ->label('Export Data')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->button(),
        ];
    }

    /** Versi untuk header halaman ListInquiries (jika lebih suka tombol di pojok kanan atas halaman). */
    public static function pageHeaderActions(): array
    {
        return [
            PageActions\ActionGroup::make([
                PageActions\Action::make('exportXlsx')->label('Excel (.xlsx)')->icon('heroicon-o-table-cells')
                    ->action(fn () => static::download('xlsx', \App\Models\Inquiry::query()->latest()->get())),
                PageActions\Action::make('exportCsv')->label('CSV (.csv)')->icon('heroicon-o-document-text')
                    ->action(fn () => static::download('csv', \App\Models\Inquiry::query()->latest()->get())),
                PageActions\Action::make('exportPdf')->label('PDF')->icon('heroicon-o-document-arrow-down')
                    ->action(fn () => static::download('pdf', \App\Models\Inquiry::query()->latest()->get())),
            ])
                ->label('Export Data')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('gray')
                ->button(),
        ];
    }

    // ==================================================================
    // Bulk actions (baris yang dicentang)
    // ==================================================================

    /** @return array<int, Tables\Actions\BulkAction> */
    public static function bulkActions(): array
    {
        return [
            Tables\Actions\BulkAction::make('exportSelectedXlsx')
                ->label('Export terpilih → Excel')
                ->icon('heroicon-o-table-cells')
                ->deselectRecordsAfterCompletion()
                ->action(fn (Collection $records) => static::download('xlsx', $records)),
            Tables\Actions\BulkAction::make('exportSelectedCsv')
                ->label('Export terpilih → CSV')
                ->icon('heroicon-o-document-text')
                ->deselectRecordsAfterCompletion()
                ->action(fn (Collection $records) => static::download('csv', $records)),
            Tables\Actions\BulkAction::make('exportSelectedPdf')
                ->label('Export terpilih → PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->deselectRecordsAfterCompletion()
                ->action(fn (Collection $records) => static::download('pdf', $records)),
        ];
    }

    // ==================================================================
    // Proses export
    // ==================================================================

    public static function download(string $format, iterable $records): ?Response
    {
        $records = collect($records);

        if ($records->isEmpty()) {
            Notification::make()->title('Tidak ada data untuk diekspor')->warning()->send();

            return null;
        }

        $rows = $records->map(fn ($record) => static::row($record))->values();
        $filename = 'data-booking-bacirita-' . now()->format('Ymd-His');

        try {
            return match ($format) {
                'csv' => static::csv($rows, $filename . '.csv'),
                'pdf' => static::pdf($rows, $filename),
                default => static::xlsx($rows, $filename . '.xlsx'),
            };
        } catch (Throwable $e) {
            report($e);
            Notification::make()->title('Export gagal')->body($e->getMessage())->danger()->send();

            return null;
        }
    }

    /** Satu baris data siap tampil (string). */
    public static function row(mixed $record): array
    {
        // Akses lewat isset (??) agar aman walau Model::shouldBeStrict() aktif & kolom tidak ada.
        $get = fn (string $key) => is_array($record) ? ($record[$key] ?? null) : ($record->{$key} ?? null);

        $date = fn ($value, string $format) => blank($value) ? '' : rescue(fn () => Carbon::parse($value)->locale('id')->translatedFormat($format), (string) $value, false);

        $status = (string) $get('status');

        return [
            'couple_name' => (string) $get('couple_name'),
            'whatsapp' => (string) $get('whatsapp'),
            'preferred_date' => $date($get('preferred_date'), 'd M Y'),
            'package' => static::packageName($record, $get),
            'status' => self::STATUS_LABELS[$status] ?? Str::headline($status),
            'hold_expires_at' => $date($get('hold_expires_at'), 'd M Y H:i'),
            'message' => (string) $get('message'),
            'created_at' => $date($get('created_at'), 'd M Y H:i'),
        ];
    }

    protected static function packageName(mixed $record, callable $get): string
    {
        $package = rescue(fn () => $get('package'), null, false); // kolom "package" ATAU relasi package()

        if (is_object($package)) {
            return (string) ($package->name ?? $package->title ?? $package->nama ?? '');
        }

        if (filled($package)) {
            return (string) $package;
        }

        $id = $get('package_id');
        if (filled($id)) {
            return (string) (collect(Bacirita::packages())->firstWhere('id', $id)['name'] ?? '#' . $id);
        }

        return '';
    }

    protected static function xlsx(Collection $rows, string $filename): Response
    {
        if (! class_exists(\ZipArchive::class)) {
            Notification::make()->title('Ekstensi PHP zip tidak aktif — diunduh sebagai CSV')->warning()->send();

            return static::csv($rows, Str::replaceLast('.xlsx', '.csv', $filename));
        }

        $path = SimpleXlsx::create(array_values(self::COLUMNS), $rows->map(fn ($r) => array_values($r)), 'Data Booking');

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend();
    }

    /** CSV ber-BOM UTF-8 dengan pemisah ";" agar langsung rapi di Excel regional Indonesia. */
    protected static function csv(Collection $rows, string $filename): Response
    {
        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_values(self::COLUMNS), ';');
            foreach ($rows as $row) {
                fputcsv($out, array_values($row), ';');
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected static function pdf(Collection $rows, string $basename): Response
    {
        $data = [
            'rows' => $rows,
            'columns' => self::COLUMNS,
            'generatedAt' => now()->locale('id')->translatedFormat('d F Y H:i'),
            'logo' => static::logoDataUri(),
        ];

        $dompdf = '\\Barryvdh\\DomPDF\\Facade\\Pdf';

        if (class_exists($dompdf)) {
            $pdf = $dompdf::loadView('exports.inquiries-pdf', $data + ['forPdf' => true])->setPaper('a4', 'landscape');

            return response()->streamDownload(fn () => print($pdf->output()), $basename . '.pdf', ['Content-Type' => 'application/pdf']);
        }

        // Fallback tanpa library: HTML print-ready (buka → Ctrl+P → Simpan sebagai PDF).
        Notification::make()
            ->title('File siap cetak diunduh')
            ->body('Library PDF belum terpasang. Buka file .html lalu tekan Ctrl+P → "Simpan sebagai PDF". Untuk PDF langsung: composer require barryvdh/laravel-dompdf')
            ->info()
            ->persistent()
            ->send();

        $html = view('exports.inquiries-pdf', $data + ['forPdf' => false])->render();

        return response()->streamDownload(fn () => print($html), $basename . '-siap-cetak.html', ['Content-Type' => 'text/html; charset=UTF-8']);
    }

    protected static function logoDataUri(): ?string
    {
        $path = public_path('logo.png');

        return is_file($path) ? 'data:image/png;base64,' . base64_encode((string) file_get_contents($path)) : null;
    }
}
