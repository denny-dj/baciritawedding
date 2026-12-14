<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Support\AdminDashboard;
use App\Support\FollowUpCsvExport;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;

/**
 * Dashboard blok B — Antrean Follow-Up Klien (prioritas utama) + download CSV.
 */
class FollowUpQueueWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Antrean Follow-Up Klien';

    public function table(Table $table): Table
    {
        return $table
            ->query(Inquiry::query()->with('package'))
            ->description('Inquiry baru & soft-hold yang perlu dihubungi. Soft-hold yang paling cepat habis tampil paling atas.')
            // Soft-hold dengan batas waktu terdekat di atas, lalu inquiry terbaru
            ->defaultSort(fn (Builder $query): Builder => $query
                ->orderByRaw('CASE WHEN hold_expires_at IS NULL THEN 1 ELSE 0 END')
                ->orderBy('hold_expires_at')
                ->orderByDesc('created_at'))
            ->columns([
                Tables\Columns\TextColumn::make('couple_name')
                    ->label('Nama Pasangan')
                    ->weight('bold')
                    ->searchable()
                    ->description(fn (Inquiry $record): ?string => filled(AdminDashboard::attr($record, 'email'))
                        ? (string) AdminDashboard::attr($record, 'email')
                        : 'Masuk ' . $record->created_at?->locale('id')->diffForHumans()),

                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('No. WhatsApp')
                    ->icon('heroicon-m-device-phone-mobile')
                    ->searchable()
                    ->copyable()
                    ->copyableState(fn (Inquiry $record): string => AdminDashboard::waNumber($record->whatsapp))
                    ->copyMessage('Nomor WhatsApp disalin'),

                Tables\Columns\TextColumn::make('preferred_date')
                    ->label('Tanggal Acara')
                    ->formatStateUsing(fn ($state): string => AdminDashboard::dateId($state, 'D, d M Y'))
                    ->sortable(),

                Tables\Columns\TextColumn::make('hold_remaining')
                    ->label('Sisa Soft-Hold')
                    ->state(fn (Inquiry $record): string => AdminDashboard::holdRemainingText($record) ?? '-')
                    ->icon(fn (Inquiry $record): ?string => AdminDashboard::holdIsUrgent($record) ? 'heroicon-m-clock' : null)
                    ->weight(fn (Inquiry $record): ?string => AdminDashboard::holdIsUrgent($record) ? 'bold' : null)
                    ->color(fn (Inquiry $record): ?string => match (true) {
                        AdminDashboard::holdIsUrgent($record), $record->isHoldExpired() => 'danger',
                        default => null,
                    }),

                Tables\Columns\TextColumn::make('package.name')
                    ->label('Paket Diminati')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => AdminDashboard::STATUS_LABELS[$state] ?? $state)
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'primary',     // hitam solid
                        'confirmed' => 'info',  // putih + garis hitam
                        default => 'gray',      // abu-abu
                    }),

                Tables\Columns\TextColumn::make('message')
                    ->label('Catatan / Pesan')
                    ->limit(40)
                    ->tooltip(fn (Inquiry $record): ?string => filled($record->message) ? (string) $record->message : null)
                    ->placeholder('—')
                    ->wrap(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_aktif')
                    ->label('Status')
                    ->options([
                        'aktif' => 'Semua Aktif (Baru + Soft-Hold)',
                        'new' => 'Baru',
                        'soft_hold' => 'Soft-Hold',
                        'confirmed' => 'Confirmed',
                    ])
                    ->default('aktif')
                    ->selectablePlaceholder(false)
                    ->query(fn (Builder $query, array $data): Builder => match ($data['value'] ?? 'aktif') {
                        'new', 'soft_hold', 'confirmed' => $query->where('status', $data['value']),
                        default => $query->whereIn('status', AdminDashboard::FOLLOW_UP_STATUSES),
                    }),

                Tables\Filters\SelectFilter::make('bulan_acara')
                    ->label('Bulan Acara')
                    ->options(fn (): array => $this->monthOptions())
                    ->query(function (Builder $query, array $data): Builder {
                        if (blank($data['value'] ?? null)) {
                            return $query;
                        }

                        $month = Carbon::createFromFormat('!Y-m', $data['value']);

                        return $query
                            ->where('preferred_date', '>=', $month->copy()->startOfMonth()->toDateString())
                            ->where('preferred_date', '<=', $month->copy()->endOfMonth()->toDateString());
                    }),

                Tables\Filters\Filter::make('rentang_tanggal')
                    ->label('Rentang Tanggal Acara')
                    ->form([
                        Forms\Components\DatePicker::make('dari')->label('Dari tanggal')->native(false)->displayFormat('d/m/Y'),
                        Forms\Components\DatePicker::make('sampai')->label('Sampai tanggal')->native(false)->displayFormat('d/m/Y'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['dari'] ?? null, fn (Builder $q, $date) => $q->where('preferred_date', '>=', Carbon::parse($date)->toDateString()))
                        ->when($data['sampai'] ?? null, fn (Builder $q, $date) => $q->where('preferred_date', '<=', Carbon::parse($date)->toDateString())))
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['dari'] ?? null) {
                            $indicators[] = 'Dari ' . AdminDashboard::dateId($data['dari'], 'd M Y');
                        }
                        if ($data['sampai'] ?? null) {
                            $indicators[] = 'Sampai ' . AdminDashboard::dateId($data['sampai'], 'd M Y');
                        }

                        return $indicators;
                    }),
            ])
            ->filtersFormColumns(3)
            ->headerActions([
                Tables\Actions\Action::make('downloadFollowUp')
                    ->label('Download Data Follow-Up (CSV / Excel)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('primary')
                    ->action(fn ($livewire) => FollowUpCsvExport::download(
                        $livewire->getFilteredSortedTableQuery()->get(),
                        'filter'
                    )),
            ])
            ->actions([
                Tables\Actions\Action::make('followUpWa')
                    ->label('Follow-Up WA')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('primary')
                    ->button()
                    ->size('xs')
                    ->url(fn (Inquiry $record): string => AdminDashboard::waFollowUpUrl($record), shouldOpenInNewTab: true),

                Tables\Actions\Action::make('konfirmasi')
                    ->label('Konfirmasi')
                    ->icon('heroicon-o-check-badge')
                    ->color('gray')
                    ->visible(fn (Inquiry $record): bool => ! in_array($record->status, ['confirmed', 'cancelled'], true))
                    ->requiresConfirmation()
                    ->modalHeading(fn (Inquiry $record): string => 'Konfirmasi booking ' . $record->couple_name . '?')
                    ->modalDescription(function (Inquiry $record): string {
                        $others = AdminDashboard::activeInquiriesOn($record->preferred_date, $record->getKey());

                        return 'Status menjadi "Confirmed" untuk tanggal ' . AdminDashboard::dateId($record->preferred_date)
                            . '. Klien lain yang aktif di tanggal ini: ' . $others . '/' . AdminDashboard::maxSlots()
                            . '. Kalender publik ikut diperbarui.';
                    })
                    ->modalSubmitActionLabel('Ya, konfirmasi')
                    ->action(function (Inquiry $record): void {
                        $others = AdminDashboard::activeInquiriesOn($record->preferred_date, $record->getKey());

                        if ($others >= AdminDashboard::maxSlots()) {
                            Notification::make()
                                ->title('Kuota tanggal sudah penuh')
                                ->body('Sudah ada ' . $others . ' klien aktif pada ' . AdminDashboard::dateId($record->preferred_date)
                                    . '. Batalkan/lepas salah satu hold dulu atau tawarkan tanggal lain.')
                                ->danger()
                                ->persistent()
                                ->send();

                            return;
                        }

                        $record->update(['status' => 'confirmed', 'hold_expires_at' => null]);
                        AdminDashboard::syncScheduleAfterConfirm($record);

                        Notification::make()->title('Booking ' . $record->couple_name . ' dikonfirmasi')->success()->send();
                    }),

                Tables\Actions\Action::make('batalkan')
                    ->label('Batalkan')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->visible(fn (Inquiry $record): bool => $record->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->modalHeading(fn (Inquiry $record): string => 'Batalkan inquiry ' . $record->couple_name . '?')
                    ->modalDescription('Status menjadi "Batal" dan slot tanggal ini dilepas. Data inquiry tetap tersimpan.')
                    ->modalSubmitActionLabel('Ya, batalkan')
                    ->action(function (Inquiry $record): void {
                        $record->update(['status' => 'cancelled', 'hold_expires_at' => null]);
                        AdminDashboard::syncScheduleAfterCancel($record);

                        Notification::make()->title('Inquiry ' . $record->couple_name . ' dibatalkan')->success()->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkAction::make('downloadTerpilih')
                    ->label('Download Data Terpilih (CSV)')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->deselectRecordsAfterCompletion()
                    ->action(fn (Collection $records) => FollowUpCsvExport::download($records, 'terpilih')),
            ])
            ->emptyStateHeading('Antrean kosong')
            ->emptyStateDescription('Tidak ada inquiry yang perlu ditindaklanjuti untuk filter ini.')
            ->emptyStateIcon('heroicon-o-inbox')
            ->paginated([10, 25, 50])
            ->defaultPaginationPageOption(10);
    }

    /** Opsi bulan: 6 bulan ke belakang s/d 18 bulan ke depan. */
    protected function monthOptions(): array
    {
        $options = [];
        $month = now()->startOfMonth()->subMonths(6);

        for ($i = 0; $i < 25; $i++) {
            $options[$month->format('Y-m')] = $month->locale('id')->translatedFormat('F Y');
            $month->addMonth();
        }

        return $options;
    }
}
