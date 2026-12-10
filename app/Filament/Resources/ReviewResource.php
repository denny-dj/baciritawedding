<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReviewResource\Pages;
use App\Models\Review;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';
    protected static ?string $navigationGroup = 'Konten Website';
    protected static ?string $navigationLabel = 'Review Sosial Media';
    protected static ?string $modelLabel = 'Review';
    protected static ?string $pluralModelLabel = 'Review Klien';
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Isi Review')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('couple_name')
                        ->label('Nama Pasangan')
                        ->required()
                        ->maxLength(120),

                    Forms\Components\Select::make('package_id')
                        ->label('Paket yang Diambil')
                        ->relationship('package', 'name')
                        ->searchable()
                        ->preload(),

                    Forms\Components\Select::make('platform')
                        ->label('Sumber Platform')
                        ->options(Review::PLATFORMS)
                        ->native(false)
                        ->live()
                        ->required(),

                    Forms\Components\Select::make('rating')
                        ->label('Rating Bintang')
                        ->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'])
                        ->visible(fn (Get $get) => in_array($get('platform'), ['bridestory', 'google'], true)),

                    Forms\Components\TextInput::make('instagram_handle')
                        ->label('Username Instagram')
                        ->prefix('@')
                        ->visible(fn (Get $get) => str_starts_with((string) $get('platform'), 'instagram')),

                    Forms\Components\DatePicker::make('posted_at')
                        ->label('Tanggal Posting')
                        ->native(false),

                    Forms\Components\Textarea::make('quote')
                        ->label('Kutipan Review')
                        ->rows(4)
                        ->required()
                        ->columnSpanFull(),
                ]),

            Forms\Components\Section::make('Bukti & Verifikasi')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('source_url')
                        ->label('URL Postingan / Highlight Asli')
                        ->url()
                        ->prefixIcon('heroicon-o-link')
                        ->placeholder('https://www.instagram.com/stories/highlights/...')
                        ->helperText('Pengunjung bisa klik tombol "Lihat Postingan Asli" untuk memverifikasi.')
                        ->columnSpanFull(),

                    Forms\Components\FileUpload::make('screenshot')
                        ->label('Screenshot / Foto Pendukung (opsional)')
                        ->image()
                        ->maxSize(3072)
                        ->disk('public')
                        ->directory('reviews'),

                    Forms\Components\Group::make([
                        Forms\Components\Toggle::make('is_published')
                            ->label('Tampilkan di website')
                            ->default(true),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                    ]),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('screenshot')
                    ->disk('public')
                    ->height(48),

                Tables\Columns\TextColumn::make('couple_name')
                    ->label('Pasangan')
                    ->description(fn (Review $record) => str($record->quote)->limit(60))
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('platform')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Review::PLATFORMS[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'instagram_story', 'instagram_feed' => 'danger',
                        'bridestory' => 'warning',
                        'google'     => 'info',
                        default      => 'gray',
                    }),

                Tables\Columns\TextColumn::make('package.name')
                    ->label('Paket')
                    ->placeholder('—'),

                Tables\Columns\TextColumn::make('source_url')
                    ->label('Link Asli')
                    ->formatStateUsing(fn () => 'Buka ↗')
                    ->url(fn (Review $record) => $record->source_url, shouldOpenInNewTab: true)
                    ->color('primary')
                    ->placeholder('Belum ada'),

                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('Tayang'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('platform')->options(Review::PLATFORMS),
                Tables\Filters\TernaryFilter::make('source_url')
                    ->label('Punya link verifikasi')
                    ->nullable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index'  => Pages\ListReviews::route('/'),
            'create' => Pages\CreateReview::route('/create'),
            'edit'   => Pages\EditReview::route('/{record}/edit'),
        ];
    }
}
