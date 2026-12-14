<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ScheduleResource\Pages;
use App\Models\Schedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ScheduleResource extends Resource
{
    protected static ?string $model = Schedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Booking & Klien';
    protected static ?string $navigationLabel = 'Jadwal & Kalender Acara';
    protected static ?string $modelLabel = 'Jadwal';
    protected static ?string $pluralModelLabel = 'Kalender Jadwal';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->columns(2)
                ->schema([
                    Forms\Components\DatePicker::make('event_date')
                        ->label('Tanggal Acara')
                        ->native(false)
                        ->displayFormat('l, d M Y')
                        ->unique(ignoreRecord: true)
                        ->validationMessages(['unique' => 'Tanggal ini sudah ada di kalender. Edit data yang ada.'])
                        ->required(),

                    Forms\Components\Toggle::make('is_published')
                        ->label('Publikasikan ke kalender website')
                        ->default(true)
                        ->inline(false),

                    Forms\Components\ToggleButtons::make('status')
                        ->label('Status Ketersediaan')
                        ->options(Schedule::STATUSES)
                        ->colors([
                            'available' => 'success',
                            'limited'   => 'warning',
                            'booked'    => 'danger',
                        ])
                        ->icons([
                            'available' => 'heroicon-o-check-circle',
                            'limited'   => 'heroicon-o-exclamation-triangle',
                            'booked'    => 'heroicon-o-x-circle',
                        ])
                        ->default('available')
                        ->inline()
                        ->required()
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('internal_note')
                        ->label('Catatan Internal')
                        ->helperText('🔒 Hanya terlihat oleh admin. Contoh: "Klien: Dinda & Arif — Venue: Hotel Mulia, DP 30%".')
                        ->rows(3)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('event_date', 'asc')
            ->columns([
                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('D, d M Y')
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Schedule::STATUSES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'available' => 'success',
                        'limited'   => 'warning',
                        'booked'    => 'danger',
                        default     => 'gray',
                    }),

                Tables\Columns\TextColumn::make('internal_note')
                    ->label('Catatan Internal')
                    ->limit(50)
                    ->tooltip(fn (Schedule $record) => $record->internal_note)
                    ->placeholder('—')
                    ->color('gray'),

                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('Publik'),
            ])
            ->filters([
                Tables\Filters\Filter::make('upcoming')
                    ->label('Hanya tanggal mendatang')
                    ->query(fn (Builder $query) => $query->whereDate('event_date', '>=', today()))
                    ->default(),

                Tables\Filters\SelectFilter::make('status')
                    ->options(Schedule::STATUSES),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('setStatus')
                        ->label('Ubah Status')
                        ->icon('heroicon-o-arrow-path')
                        ->form([
                            Forms\Components\Select::make('status')
                                ->options(Schedule::STATUSES)
                                ->required(),
                        ])
                        ->action(fn (Collection $records, array $data) => $records->each->update(['status' => $data['status']]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListSchedules::route('/'),
            'create' => Pages\CreateSchedule::route('/create'),
            'edit'   => Pages\EditSchedule::route('/{record}/edit'),
        ];
    }
}
