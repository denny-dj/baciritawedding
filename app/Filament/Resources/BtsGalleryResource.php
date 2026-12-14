<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BtsGalleryResource\Pages;
use App\Models\BtsGallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/** Fitur 6 — Galeri Bacirita Wedding (Behind The Scenes): foto & video tim di lapangan. */
class BtsGalleryResource extends Resource
{
    protected static ?string $model = BtsGallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';

    protected static ?string $navigationGroup = 'Konten & Etalase';

    protected static ?string $navigationLabel = 'Galeri BTS';

    protected static ?string $modelLabel = 'Media BTS';

    protected static ?string $pluralModelLabel = 'Galeri Bacirita Wedding (BTS)';

    protected static ?string $slug = 'galeri-bts';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        $isVideo = fn (Get $get) => $get('media_type') === 'video';

        return $form->schema([
            Forms\Components\Section::make('Media')
                ->schema([
                    Forms\Components\Radio::make('media_type')
                        ->label('Jenis Media')
                        ->options(BtsGallery::TYPES)
                        ->default('photo')
                        ->inline()
                        ->live()
                        ->required(),

                    Forms\Components\FileUpload::make('photo')
                        ->label('Foto')
                        ->disk('public')
                        ->directory('bts/photos')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
                        ->imageResizeMode('contain')
                        ->imageResizeTargetWidth('1800')
                        ->maxSize(5120)
                        ->required(fn (Get $get) => $get('media_type') !== 'video')
                        ->visible(fn (Get $get) => $get('media_type') !== 'video'),

                    Forms\Components\FileUpload::make('video_file')
                        ->label('File Video (MP4/WebM)')
                        ->helperText('Disarankan < 12 MB (kompres dulu). Untuk video besar, pakai link YouTube di bawah.')
                        ->disk('public')
                        ->directory('bts/videos')
                        ->visibility('public')
                        ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                        ->maxSize(51200)
                        ->required(fn (Get $get) => $isVideo($get) && blank($get('video_url')))
                        ->visible($isVideo),

                    Forms\Components\TextInput::make('video_url')
                        ->label('atau Link Video (YouTube / URL MP4)')
                        ->url()
                        ->placeholder('https://youtu.be/xxxxxxxxxxx')
                        ->live(onBlur: true)
                        ->visible($isVideo),

                    Forms\Components\FileUpload::make('thumbnail')
                        ->label('Thumbnail / Poster Video (opsional)')
                        ->helperText('Jika kosong & memakai YouTube, thumbnail diambil otomatis dari YouTube.')
                        ->disk('public')
                        ->directory('bts/thumbnails')
                        ->visibility('public')
                        ->image()
                        ->imageResizeMode('contain')
                        ->imageResizeTargetWidth('1200')
                        ->maxSize(3072)
                        ->visible($isVideo),
                ]),

            Forms\Components\Section::make('Keterangan')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Judul')
                        ->placeholder('Persiapan akad di Masjid ...')
                        ->maxLength(150),
                    Forms\Components\DatePicker::make('taken_at')
                        ->label('Tanggal Kegiatan')
                        ->native(false)
                        ->displayFormat('d F Y'),
                    Forms\Components\Textarea::make('caption')
                        ->label('Caption')
                        ->rows(2)
                        ->maxLength(500)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('Urutan')
                        ->numeric()
                        ->default(0),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Tampilkan di website')
                        ->default(true)
                        ->inline(false),
                ])
                ->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('preview')
                    ->label('Pratinjau')
                    ->state(fn (BtsGallery $record) => $record->thumb_url)
                    ->square()
                    ->size(56),
                Tables\Columns\TextColumn::make('title')->label('Judul')->searchable()->placeholder('—')
                    ->description(fn (BtsGallery $record) => $record->caption ? \Illuminate\Support\Str::limit($record->caption, 60) : null),
                Tables\Columns\TextColumn::make('media_type')->label('Jenis')->badge()
                    ->formatStateUsing(fn (?string $state) => BtsGallery::TYPES[$state] ?? $state)
                    ->color(fn (?string $state) => $state === 'video' ? 'danger' : 'info'),
                Tables\Columns\TextColumn::make('taken_at')->label('Tanggal')->date('d M Y')->sortable(),
                Tables\Columns\ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('media_type')->label('Jenis')->options(BtsGallery::TYPES),
                Tables\Filters\TernaryFilter::make('is_active')->label('Status Tampil'),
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
            ->emptyStateHeading('Belum ada foto/video BTS')
            ->emptyStateDescription('Unggah dokumentasi tim Bacirita Wedding saat bertugas di lapangan.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBtsGalleries::route('/'),
            'create' => Pages\CreateBtsGallery::route('/create'),
            'edit' => Pages\EditBtsGallery::route('/{record}/edit'),
        ];
    }
}
