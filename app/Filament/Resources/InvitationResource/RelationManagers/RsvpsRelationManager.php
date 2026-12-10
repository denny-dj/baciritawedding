<?php

namespace App\Filament\Resources\InvitationResource\RelationManagers;

use App\Models\InvitationRsvp;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

class RsvpsRelationManager extends RelationManager
{
    protected static string $relationship = 'rsvps';

    protected static ?string $title = 'RSVP & Ucapan Tamu';

    protected static ?string $modelLabel = 'RSVP';

    protected static ?string $pluralModelLabel = 'RSVP';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('guest_name')
                    ->label('Nama Tamu')
                    ->required()
                    ->maxLength(100),
                Forms\Components\Select::make('attendance')
                    ->label('Kehadiran')
                    ->options(InvitationRsvp::ATTENDANCE)
                    ->default('hadir')
                    ->required()
                    ->native(false),
                Forms\Components\TextInput::make('guest_count')
                    ->label('Jumlah Orang')
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(20)
                    ->default(1)
                    ->required(),
                Forms\Components\Toggle::make('is_approved')
                    ->label('Tampilkan di halaman undangan')
                    ->default(true)
                    ->inline(false),
                Forms\Components\Textarea::make('message')
                    ->label('Ucapan & Doa')
                    ->rows(4)
                    ->maxLength(1000)
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('guest_name')
            ->description(fn (): string => $this->summary())
            ->columns([
                Tables\Columns\TextColumn::make('guest_name')
                    ->label('Nama Tamu')
                    ->searchable()
                    ->weight('medium')
                    ->description(fn (InvitationRsvp $record) => $record->created_at?->locale('id')->diffForHumans()),

                Tables\Columns\TextColumn::make('attendance')
                    ->label('Kehadiran')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => InvitationRsvp::ATTENDANCE[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'hadir' => 'success',
                        'tidak_hadir' => 'danger',
                        default => 'warning',
                    }),

                Tables\Columns\TextColumn::make('guest_count')
                    ->label('Orang')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('message')
                    ->label('Ucapan')
                    ->limit(80)
                    ->tooltip(fn (InvitationRsvp $record) => $record->message)
                    ->wrap()
                    ->toggleable(),

                Tables\Columns\ToggleColumn::make('is_approved')
                    ->label('Tampil'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dikirim')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('attendance')
                    ->label('Kehadiran')
                    ->options(InvitationRsvp::ATTENDANCE),
                Tables\Filters\TernaryFilter::make('is_approved')
                    ->label('Ditampilkan'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->label('Tambah RSVP Manual'),

                Tables\Actions\Action::make('unduhCsv')
                    ->label('Unduh CSV')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('gray')
                    ->action(fn () => $this->downloadCsv()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('tampilkan')
                        ->label('Tampilkan di undangan')
                        ->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['is_approved' => true]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\BulkAction::make('sembunyikan')
                        ->label('Sembunyikan dari undangan')
                        ->icon('heroicon-o-eye-slash')
                        ->color('warning')
                        ->action(fn (Collection $records) => $records->each->update(['is_approved' => false]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada RSVP')
            ->emptyStateDescription('Konfirmasi kehadiran & ucapan tamu akan muncul di sini.');
    }

    /** Ringkasan kehadiran di atas tabel. */
    protected function summary(): string
    {
        $rows = $this->getOwnerRecord()
            ->rsvps()
            ->selectRaw('attendance, COUNT(*) AS total, COALESCE(SUM(guest_count), 0) AS guests')
            ->groupBy('attendance')
            ->get()
            ->keyBy('attendance');

        return sprintf(
            'Hadir: %d konfirmasi (%d orang) · Tidak hadir: %d · Masih ragu: %d',
            (int) ($rows->get('hadir')->total ?? 0),
            (int) ($rows->get('hadir')->guests ?? 0),
            (int) ($rows->get('tidak_hadir')->total ?? 0),
            (int) ($rows->get('ragu')->total ?? 0),
        );
    }

    /** Export RSVP ke CSV (pemisah ";" agar langsung rapi di Excel lokal Indonesia). */
    protected function downloadCsv()
    {
        $invitation = $this->getOwnerRecord();
        $filename = 'rsvp-' . $invitation->slug . '-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($invitation) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar karakter UTF-8 terbaca di Excel
            fputcsv($out, ['Nama Tamu', 'Kehadiran', 'Jumlah Orang', 'Ucapan', 'Ditampilkan', 'Waktu Kirim'], ';');

            $invitation->rsvps()->orderBy('created_at')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $rsvp) {
                    fputcsv($out, [
                        $rsvp->guest_name,
                        $rsvp->attendance_label,
                        $rsvp->guest_count,
                        $rsvp->message,
                        $rsvp->is_approved ? 'Ya' : 'Tidak',
                        $rsvp->created_at?->format('d/m/Y H:i'),
                    ], ';');
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
