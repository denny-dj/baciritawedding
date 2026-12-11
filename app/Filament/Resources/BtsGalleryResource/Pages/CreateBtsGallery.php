<?php

namespace App\Filament\Resources\BtsGalleryResource\Pages;

use App\Filament\Resources\BtsGalleryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBtsGallery extends CreateRecord
{
    protected static string $resource = BtsGalleryResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
