<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageResource\Pages;
use App\Models\Package;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PackageResource extends Resource
{
    protected static ?string $model = Package::class;

    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationGroup = 'Kemitraan & Tim';
    protected static ?string $navigationLabel = 'Paket Layanan';
    protected static ?string $modelLabel = 'Paket';
    protected static ?string $pluralModelLabel = 'Paket Wedding';
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Informasi Paket')
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->label('Nama Paket')
                        ->required()
                        ->maxLength(120),

                    Forms\Components\TextInput::make('tagline')
                        ->maxLength(180)
                        ->placeholder('Untuk perayaan hangat bersama orang terdekat'),

                    Forms\Components\TextInput::make('price_start')
                        ->label('Harga Mulai')
                        ->numeric()
                        ->prefix('Rp')
                        ->minValue(0)
                        ->required(),

                    Forms\Components\TextInput::make('guest_estimate')
                        ->label('Estimasi Jumlah Tamu')
                        ->placeholder('100 – 300 tamu')
                        ->maxLength(60),

                    Forms\Components\TextInput::make('badge')
                        ->label('Badge Highlight')
                        ->placeholder('Most Popular')
                        ->datalist(['Most Popular', 'Best Value', 'Signature', 'New'])
                        ->maxLength(40),

                    Forms\Components\TextInput::make('sort_order')
                        ->label('Urutan Tampil')
                        ->numeric()
                        ->default(0),

                    Forms\Components\Toggle::make('is_active')
                        ->label('Aktif (tampil di website)')
                        ->default(true),
                ]),

            Forms\Components\Section::make('Benefit & Fasilitas')
                ->description('Seret untuk mengubah urutan. Setiap baris = satu poin benefit.')
                ->schema([
                    Forms\Components\Repeater::make('benefits')
                        ->hiddenLabel()
                        ->simple(
                            Forms\Components\TextInput::make('benefit')
                                ->placeholder('Contoh: Dekorasi pelaminan & photobooth')
                                ->required()
                                ->maxLength(160),
                        )
                        ->reorderable()
                        ->defaultItems(3)
                        ->addActionLabel('Tambah benefit'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Paket')
                    ->description(fn (Package $record) => $record->tagline)
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('price_start')
                    ->label('Harga Mulai')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                Tables\Columns\TextColumn::make('guest_estimate')
                    ->label('Tamu'),

                Tables\Columns\TextColumn::make('benefits')
                    ->label('Benefit')
                    ->state(fn (Package $record) => count($record->benefits ?? []) . ' item')
                    ->color('gray'),

                Tables\Columns\TextColumn::make('badge')
                    ->badge()
                    ->color('warning')
                    ->placeholder('—'),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label('Aktif'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ReplicateAction::make()
                    ->label('Duplikat')
                    ->beforeReplicaSaved(fn (Package $replica) => $replica->name .= ' (Copy)'),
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
            'index'  => Pages\ListPackages::route('/'),
            'create' => Pages\CreatePackage::route('/create'),
            'edit'   => Pages\EditPackage::route('/{record}/edit'),
        ];
    }
}
