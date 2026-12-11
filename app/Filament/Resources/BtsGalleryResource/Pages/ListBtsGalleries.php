<?php

namespace App\Filament\Resources\BtsGalleryResource\Pages;

use App\Filament\Resources\BtsGalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBtsGalleries extends ListRecords
{
    protected static string $resource = BtsGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Tambah Foto/Video BTS')->icon('heroicon-o-plus'),
        ];
    }
}
