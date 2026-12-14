<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InquiryResource\Pages;
use App\Models\Inquiry;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InquiryResource extends Resource
{
    protected static ?string $model = Inquiry::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';
    protected static ?string $navigationGroup = 'Booking & Klien';
    protected static ?string $navigationLabel = 'Inquiry Booking Tanggal';
    protected static ?string $modelLabel = 'Inquiry';
    protected static ?string $pluralModelLabel = 'Booking Inquiries';
    protected static ?int $navigationSort = 1;

    /** Badge sidebar: jumlah inquiry "new" + "soft_hold" yang masa hold-nya masih aktif. */
    public static function getNavigationBadge(): ?string
    {
        $count = \App\Support\AdminDashboard::pendingFollowUpCount();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'primary';
    }

    public static function getNavigationBadgeTooltip(): ?string
    {
        return 'Inquiry baru & soft-hold aktif yang perlu ditindaklanjuti';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Calon Klien')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('couple_name')
                        ->label('Nama Pasangan')
                        ->required(),

                    Forms\Components\TextInput::make('whatsapp')
                        ->label('No. WhatsApp')
                        ->tel()
                        ->required(),

                    Forms\Components\DatePicker::make('preferred_date')
                        ->label('Tanggal Pilihan')
                        ->native(false)
                        ->displayFormat('l, d M Y')
                        ->required(),

                    Forms\Components\Select::make('package_id')
                        ->label('Paket Pilihan')
                        ->relationship('package', 'name')
                        ->preload(),

                    Forms\Components\Textarea::make('message')
                        ->label('Pesan dari Klien')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Tindak Lanjut')
                ->columns(2)
                ->schema([
                    Forms\Components\Select::make('status')
                        ->options(Inquiry::STATUSES)
                        ->default('new')
                        ->native(false)
                        ->required(),

                    Forms\Components\DateTimePicker::make('hold_expires_at')
                        ->label('Soft-Hold Berakhir')
                        ->native(false)
                        ->seconds(false),

                    Forms\Components\Textarea::make('admin_note')
                        ->label('Catatan Admin')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Masuk')
                    ->since()
                    ->sortable(),

                Tables\Columns\TextColumn::make('couple_name')
                    ->label('Pasangan')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->icon('heroicon-o-chat-bubble-oval-left')
                    ->url(fn (Inquiry $record) => $record->whatsapp_link, shouldOpenInNewTab: true)
                    ->searchable(),

                Tables\Columns\TextColumn::make('preferred_date')
                    ->label('Tanggal')
                    ->date('D, d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('package.name')
                    ->label('Paket')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Inquiry::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'new'       => 'warning',
                        'contacted' => 'info',
                        'soft_hold' => 'primary',
                        'confirmed' => 'success',
                        'cancelled' => 'gray',
                        default     => 'gray',
                    }),

                Tables\Columns\TextColumn::make('hold_expires_at')
                    ->label('Hold s/d')
                    ->dateTime('d M, H:i')
                    ->color(fn (Inquiry $record) => $record->isHoldExpired() ? 'danger' : null)
                    ->description(fn (Inquiry $record) => $record->isHoldExpired() ? 'Kedaluwarsa' : null)
                    ->placeholder('—'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(Inquiry::STATUSES),
            ])
            ->actions([
                Tables\Actions\Action::make('chat')
                    ->label('Chat')
                    ->icon('heroicon-o-chat-bubble-left-ellipsis')
                    ->color('success')
                    ->url(fn (Inquiry $record) => $record->whatsapp_link . '?text=' . rawurlencode(
                        "Halo {$record->couple_name}, terima kasih sudah menghubungi " . config('wedding.brand_name')
                        . '. Kami ingin menindaklanjuti reservasi tanggal '
                        . $record->preferred_date->translatedFormat('l, d F Y') . '.'
                    ), shouldOpenInNewTab: true),

                Tables\Actions\Action::make('confirm')
                    ->label('Konfirmasi Booking')
                    ->icon('heroicon-o-check-badge')
                    ->color('primary')
                    ->visible(fn (Inquiry $record) => $record->status !== 'confirmed')
                    ->requiresConfirmation()
                    ->modalDescription('Status inquiry menjadi "Confirmed" dan tanggal di kalender otomatis ditandai Booked.')
                    ->action(function (Inquiry $record): void {
                        $record->update(['status' => 'confirmed', 'hold_expires_at' => null]);

                        Schedule::updateOrCreate(
                            ['event_date' => $record->preferred_date->toDateString()],
                            [
                                'status'        => 'booked',
                                'is_published'  => true,
                                'internal_note' => "Klien: {$record->couple_name} ({$record->whatsapp})"
                                    . ($record->package ? " — Paket {$record->package->name}" : ''),
                            ]
                        );

                        Notification::make()->title('Booking dikonfirmasi & kalender diperbarui')->success()->send();
                    }),

                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListInquiries::route('/'),
            'create' => Pages\CreateInquiry::route('/create'),
            'edit'   => Pages\EditInquiry::route('/{record}/edit'),
        ];
    }
}
