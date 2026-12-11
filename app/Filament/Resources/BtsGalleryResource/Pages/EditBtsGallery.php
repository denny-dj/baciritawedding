<?php

namespace App\Filament\Resources\BtsGalleryResource\Pages;

use App\Filament\Resources\BtsGalleryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBtsGallery extends EditRecord
{
    protected static string $resource = BtsGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
