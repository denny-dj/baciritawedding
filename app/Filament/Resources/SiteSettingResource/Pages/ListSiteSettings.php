<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use App\Models\SiteSetting;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSiteSettings extends ListRecords
{
    protected static string $resource = SiteSettingResource::class;

    /**
     * Karena pengaturan hanya satu baris, menu langsung diarahkan ke form edit.
     */
    public function mount(): void
    {
        parent::mount();

        if ($record = SiteSetting::query()->first()) {
            $this->redirect(SiteSettingResource::getUrl('edit', ['record' => $record]));
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()->label('Buat Pengaturan'),
        ];
    }
}
