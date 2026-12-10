<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\SiteSettingResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSiteSetting extends EditRecord
{
    protected static string $resource = SiteSettingResource::class;

    protected static ?string $title = 'Pengaturan WhatsApp & Media Sosial';

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('lihat_website')
                ->label('Lihat Halaman Depan')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(url('/'))
                ->openUrlInNewTab(),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Pengaturan WhatsApp berhasil disimpan';
    }
}
