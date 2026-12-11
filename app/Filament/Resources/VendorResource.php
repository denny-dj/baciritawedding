<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VendorResource\Pages;
use App\Models\Vendor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/** Fitur 5 & 12 — Vendor rekanan + galeri foto hasil kerja sama. */
class VendorResource extends Resource
{
    protected static ?string $model = Vendor::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Konten Website';

    protected static ?string $navigationLabel = 'Vendor Rekanan';

    protected static ?string $modelLabel = 'Vendor';

    protected static ?string $pluralModelLabel = 'Vendor Rekanan';

    protected static ?string $slug = 'vendor-rekanan';

    protected static ?int $navigationSort = 61;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Profil Vendor')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Vendor')
                        ->required()
                        ->maxLength(150),
                    Forms\Components\Select::make('category')
                        ->label('Kategori')
                        ->options(Vendor::categoryOptions())
                        ->required()
                        ->native(false),
                    Forms\Components\Textarea::make('description')
                        ->label('Deskripsi Singkat')
                        ->rows(3)
                        ->maxLength(1000)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('instagram_url')
                        ->label('Link Instagram')
                        ->url()
                        ->placeholder('https://instagram.com/namavendor')
                        ->maxLength(255),
                    Forms\Components\FileUpload::make('logo')
                        ->label('Logo Vendor')
                        ->disk('public')
                        ->directory('vendors/logos')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
                        ->imageResizeMode('contain')
                        ->imageResizeTargetWidth('400')
                        ->maxSize(2048),
                ])
                ->columns(2),

            Forms\Components\Section::make('Galeri Hasil Kerja Sama dengan Bacirita Wedding')
                ->schema([
                    Forms\Components\FileUpload::make('portfolio_photos')
                        ->label('Foto Kolaborasi')
                        ->helperText('Pilih banyak sekaligus & urutkan dengan drag. Maks. 20 foto @ 4 MB.')
                        ->disk('public')
                        ->directory('vendors/portfolio')
                        ->visibility('public')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->appendFiles()
                        ->panelLayout('grid')
                        ->imageResizeMode('contain')
                        ->imageResizeTargetWidth('1600')
                        ->maxFiles(20)
                        ->maxSize(4096),
                ]),

            Forms\Components\Section::make('Tampilan')
                ->schema([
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
                Tables\Columns\ImageColumn::make('logo')->label('Logo')->disk('public')->circular()->size(40),
                Tables\Columns\TextColumn::make('name')->label('Nama Vendor')->searchable()->weight('medium')
                    ->description(fn (Vendor $record) => $record->instagram_url ? str_replace(['https://', 'http://', 'www.'], '', $record->instagram_url) : null),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()
                    ->formatStateUsing(fn (?string $state) => Vendor::CATEGORIES[$state]['label'] ?? $state)
                    ->sortable(),
                Tables\Columns\TextColumn::make('photos_total')->label('Foto')
                    ->state(fn (Vendor $record) => count($record->portfolio_photos ?? []))
                    ->badge()->color('info')->alignCenter(),
                Tables\Columns\ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(Vendor::categoryOptions()),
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
            ->emptyStateHeading('Belum ada vendor rekanan')
            ->emptyStateDescription('Tambahkan vendor per kategori (Venue, Dekorasi, Katering, dll.) beserta foto hasil kerja sama.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVendors::route('/'),
            'create' => Pages\CreateVendor::route('/create'),
            'edit' => Pages\EditVendor::route('/{record}/edit'),
        ];
    }
}
