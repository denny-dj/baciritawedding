<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PortfolioResource\Pages;
use App\Models\Portfolio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PortfolioResource extends Resource
{
    protected static ?string $model = Portfolio::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationGroup = 'Konten & Etalase';
    protected static ?string $navigationLabel = 'Cerita Pasangan / Portofolio';
    protected static ?string $modelLabel = 'Portofolio';
    protected static ?string $pluralModelLabel = 'Portofolio Klien';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Group::make()
                ->columnSpan(['lg' => 2])
                ->schema([
                    Forms\Components\Section::make('Detail Acara')
                        ->columns(2)
                        ->schema([
                            Forms\Components\TextInput::make('couple_name')
                                ->label('Nama Pasangan')
                                ->placeholder('Nadia & Rizky')
                                ->required()
                                ->maxLength(120),

                            Forms\Components\Select::make('category')
                                ->label('Kategori Tema')
                                ->options(Portfolio::CATEGORIES)
                                ->native(false)
                                ->required(),

                            Forms\Components\DatePicker::make('event_date')
                                ->label('Tanggal Acara')
                                ->native(false)
                                ->displayFormat('d M Y'),

                            Forms\Components\TextInput::make('venue')
                                ->label('Lokasi / Venue')
                                ->maxLength(160),

                            Forms\Components\Textarea::make('concept')
                                ->label('Deskripsi Konsep')
                                ->rows(5)
                                ->columnSpanFull(),
                        ]),

                    Forms\Components\Section::make('Galeri Foto')
                        ->description('Upload banyak foto sekaligus. Seret thumbnail untuk mengatur urutan tampil di lightbox.')
                        ->schema([
                            Forms\Components\FileUpload::make('gallery_images')
                                ->hiddenLabel()
                                ->image()
                                ->multiple()
                                ->reorderable()
                                ->appendFiles()
                                ->panelLayout('grid')
                                ->maxFiles(40)
                                ->maxSize(4096)
                                ->disk('public')
                                ->directory('portfolios/gallery')
                                ->imageResizeMode('contain')
                                ->imageResizeTargetWidth('2000'),
                        ]),
                ]),

            Forms\Components\Group::make()
                ->columnSpan(['lg' => 1])
                ->schema([
                    Forms\Components\Section::make('Foto Sampul')
                        ->schema([
                            Forms\Components\FileUpload::make('cover_image')
                                ->hiddenLabel()
                                ->image()
                                ->imageEditor()
                                ->imageCropAspectRatio('4:5')
                                ->maxSize(4096)
                                ->disk('public')
                                ->directory('portfolios/covers')
                                ->required(),
                        ]),

                    Forms\Components\Section::make('Publikasi')
                        ->schema([
                            Forms\Components\Toggle::make('is_published')
                                ->label('Tampilkan di website')
                                ->default(true),

                            Forms\Components\Toggle::make('is_featured')
                                ->label('Jadikan background Hero')
                                ->helperText('Sampul portofolio featured terbaru dipakai sebagai foto Hero.'),

                            Forms\Components\TextInput::make('sort_order')
                                ->label('Urutan Tampil')
                                ->numeric()
                                ->default(0),
                        ]),
                ]),
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->label('Sampul')
                    ->disk('public')
                    ->height(64)
                    ->extraImgAttributes(['class' => 'rounded-lg object-cover']),

                Tables\Columns\TextColumn::make('couple_name')
                    ->label('Pasangan')
                    ->description(fn (Portfolio $record) => $record->venue)
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('category')
                    ->label('Tema')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => Portfolio::CATEGORIES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) {
                        'intimate'    => 'warning',
                        'outdoor'     => 'success',
                        'ballroom'    => 'primary',
                        'traditional' => 'danger',
                        default       => 'gray',
                    }),

                Tables\Columns\TextColumn::make('event_date')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\TextColumn::make('gallery_images')
                    ->label('Foto')
                    ->state(fn (Portfolio $record) => count($record->gallery_images ?? []) . ' foto')
                    ->color('gray'),

                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Hero')
                    ->boolean(),

                Tables\Columns\ToggleColumn::make('is_published')
                    ->label('Tayang'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')
                    ->label('Tema')
                    ->options(Portfolio::CATEGORIES),
                Tables\Filters\TernaryFilter::make('is_published')->label('Publikasi'),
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
            'index'  => Pages\ListPortfolios::route('/'),
            'create' => Pages\CreatePortfolio::route('/create'),
            'edit'   => Pages\EditPortfolio::route('/{record}/edit'),
        ];
    }
}
