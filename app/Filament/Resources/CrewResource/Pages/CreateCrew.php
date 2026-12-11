<?php

namespace App\Filament\Resources\CrewResource\Pages;

use App\Filament\Resources\CrewResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCrew extends CreateRecord
{
    protected static string $resource = CrewResource::class;

    protected function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
