<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HeroSlideResource\Pages;
use App\Models\HeroSlide;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/** Fitur 7 — Hero dinamis: video hero / slideshow foto klien + teks & tombol CTA. */
class HeroSlideResource extends Resource
{
    protected static ?string $model = HeroSlide::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?string $navigationGroup = 'Konten & Etalase';

    protected static ?string $navigationLabel = 'Hero / Slideshow';

    protected static ?string $modelLabel = 'Slide Hero';

    protected static ?string $pluralModelLabel = 'Hero / Slideshow';

    protected static ?string $slug = 'hero-slides';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        $isVideo = fn (Get $get) => $get('media_type') === 'video';

        return $form->schema([
            Forms\Components\Section::make('Media')
                ->description('Slide foto bergantian otomatis. Slide video diputar tanpa suara (muted) & berulang.')
                ->schema([
                    Forms\Components\Radio::make('media_type')
                        ->label('Jenis Slide')
                        ->options(HeroSlide::TYPES)
                        ->default('image')
                        ->inline()
                        ->live()
                        ->required(),

                    Forms\Components\FileUpload::make('image')
                        ->label(fn (Get $get) => $isVideo($get) ? 'Poster Video (gambar sebelum video termuat)' : 'Foto Klien')
                        ->helperText('Landscape 16:9, min. lebar 1920 px. Maks. 5 MB.')
                        ->disk('public')
                        ->directory('hero')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios(['16:9', '4:3'])
                        ->imageResizeMode('contain')
                        ->imageResizeTargetWidth('2400')
                        ->maxSize(5120)
                        ->required(fn (Get $get) => ! $isVideo($get)),

                    Forms\Components\FileUpload::make('video_file')
                        ->label('File Video (MP4/WebM)')
                        ->helperText('Durasi 10–30 detik, < 12 MB agar cepat dimuat.')
                        ->disk('public')
                        ->directory('hero/videos')
                        ->visibility('public')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                        ->maxSize(51200)
                        ->required(fn (Get $get) => $isVideo($get) && blank($get('video_url')))
                        ->visible($isVideo),

                    Forms\Components\TextInput::make('video_url')
                        ->label('atau URL Video MP4 langsung')
                        ->url()
                        ->helperText('Link file .mp4 (bukan YouTube) agar bisa autoplay sebagai latar.')
                        ->live(onBlur: true)
                        ->visible($isVideo),
                ]),

            Forms\Components\Section::make('Teks & Tombol')
                ->description('Kosongkan teks untuk memakai teks bawaan (config/bacirita.php).')
                ->schema([
                    Forms\Components\TextInput::make('eyebrow')->label('Teks Kecil di Atas Judul')->placeholder('Islamic Wedding & Planner')->maxLength(120),
                    Forms\Components\TextInput::make('title')->label('Judul')->placeholder('Setiap cinta punya cerita.')->maxLength(200),
                    Forms\Components\Textarea::make('subtitle')->label('Subjudul')->rows(2)->maxLength(400)->columnSpanFull(),
                    Forms\Components\TextInput::make('cta_label')->label('Label Tombol Utama')->placeholder('Konsultasi Gratis')->maxLength(60),
                    Forms\Components\Select::make('cta_action')
                        ->label('Aksi Tombol Utama')
                        ->options(HeroSlide::CTA_ACTIONS)
                        ->default('konsultasi')
                        ->required()
                        ->live()
                        ->native(false),
                    Forms\Components\TextInput::make('cta_url')
                        ->label('URL Tombol')
                        ->placeholder('#paket atau https://...')
                        ->maxLength(255)
                        ->required(fn (Get $get) => $get('cta_action') === 'url')
                        ->visible(fn (Get $get) => $get('cta_action') === 'url'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Tampilan')
                ->schema([
                    Forms\Components\TextInput::make('sort_order')->label('Urutan')->numeric()->default(0),
                    Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true)->inline(false),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->description('Tombol kedua "Booking Tanggal" (#kalender) selalu tampil di hero.')
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Media')->disk('public')->width(96)->height(54),
                Tables\Columns\TextColumn::make('media_type')->label('Jenis')->badge()
                    ->formatStateUsing(fn (?string $state) => HeroSlide::TYPES[$state] ?? $state)
                    ->color(fn (?string $state) => $state === 'video' ? 'danger' : 'info'),
                Tables\Columns\TextColumn::make('title')->label('Judul')->placeholder('(teks bawaan)')->limit(50),
                Tables\Columns\TextColumn::make('cta_action')->label('Tombol')
                    ->formatStateUsing(fn (?string $state, HeroSlide $record) => ($record->cta_label ?: 'Default') . ' → ' . (HeroSlide::CTA_ACTIONS[$state] ?? $state))
                    ->color('gray'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada slide hero')
            ->emptyStateDescription('Selama kosong, hero memakai latar hitam dengan teks bawaan.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHeroSlides::route('/'),
            'create' => Pages\CreateHeroSlide::route('/create'),
            'edit' => Pages\EditHeroSlide::route('/{record}/edit'),
        ];
    }
}
