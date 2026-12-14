<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CrewResource\Pages;
use App\Models\Crew;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/** Fitur 4 — Kelola 10 Crew Bacirita Wedding (tampil di modal/section #tentang). */
class CrewResource extends Resource
{
    protected static ?string $model = Crew::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Kemitraan & Tim';

    protected static ?string $navigationLabel = 'Tim / Crew BW';

    protected static ?string $modelLabel = 'Crew';

    protected static ?string $pluralModelLabel = 'Crew Bacirita Wedding';

    protected static ?string $slug = 'crew';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()
                ->schema([
                    Forms\Components\FileUpload::make('photo')
                        ->label('Foto')
                        ->helperText('Rasio 3:4 (potret) agar seragam. Maks. 3 MB.')
                        ->disk('public')
                        ->directory('crews')
                        ->visibility('public')
                        ->image()
                        ->imageEditor()
                        ->imageEditorAspectRatios(['3:4', '1:1'])
                        ->imageResizeMode('cover')
                        ->imageCropAspectRatio('3:4')
                        ->imageResizeTargetWidth('600')
                        ->imageResizeTargetHeight('800')
                        ->maxSize(3072)
                        ->columnSpanFull(),
                    Forms\Components\TextInput::make('name')
                        ->label('Nama')
                        ->required()
                        ->maxLength(100),
                    Forms\Components\TextInput::make('position')
                        ->label('Posisi / Jabatan')
                        ->placeholder('Wedding Planner, Coordinator, MC ...')
                        ->maxLength(100),
                    Forms\Components\TextInput::make('instagram_url')
                        ->label('Link Instagram (opsional)')
                        ->url()
                        ->placeholder('https://instagram.com/...')
                        ->maxLength(255),
                    Forms\Components\TextInput::make('sort_order')
                        ->label('Urutan')
                        ->numeric()
                        ->default(fn () => (int) Crew::max('sort_order') + 1)
                        ->helperText('Angka kecil tampil lebih dulu. Bisa juga diurutkan dengan drag di tabel.'),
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
            ->description('Website menampilkan ' . Crew::DISPLAY_LIMIT . ' crew aktif teratas sesuai urutan.')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')->label('#')->sortable()->width('60px'),
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->disk('public')->circular()->size(44),
                Tables\Columns\TextColumn::make('name')->label('Nama')->searchable()->weight('medium'),
                Tables\Columns\TextColumn::make('position')->label('Posisi')->searchable()->color('gray'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Tampil'),
            ])
            ->filters([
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
            ->emptyStateHeading('Belum ada data crew')
            ->emptyStateDescription('Tambahkan 10 anggota crew, atau jalankan: php artisan db:seed --class=CrewSeeder');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCrews::route('/'),
            'create' => Pages\CreateCrew::route('/create'),
            'edit' => Pages\EditCrew::route('/{record}/edit'),
        ];
    }
}
