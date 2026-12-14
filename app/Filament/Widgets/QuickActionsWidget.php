<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\InvitationResource;
use App\Filament\Resources\PortfolioResource;
use App\Filament\Resources\SiteSettingResource;
use App\Filament\Resources\VendorResource;
use App\Models\SiteSetting;
use Filament\Widgets\Widget;
use Throwable;

/**
 * Dashboard blok D — Pintasan aksi cepat.
 * URL dibuat dinamis lewat Resource::getUrl() sehingga ikut berubah bila slug/route resource berubah.
 */
class QuickActionsWidget extends Widget
{
    protected static string $view = 'filament.widgets.quick-actions';

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 1];

    protected function getViewData(): array
    {
        $settingUrl = $this->url(SiteSettingResource::class, 'index');

        // Pengaturan bersifat tunggal: langsung buka form edit bila datanya sudah ada.
        try {
            $setting = SiteSetting::query()->first();
            if ($setting) {
                $settingUrl = $this->url(SiteSettingResource::class, 'edit', ['record' => $setting]) ?? $settingUrl;
            }
        } catch (Throwable) {
            // tabel belum ada → pakai halaman index
        }

        $actions = [
            [
                'label' => 'Tambah Cerita Pasangan Baru',
                'hint' => 'Portofolio & galeri acara',
                'icon' => 'heroicon-o-photo',
                'url' => $this->url(PortfolioResource::class, 'create'),
            ],
            [
                'label' => 'Tambah Vendor Rekanan',
                'hint' => 'Mitra foto, rias, dekor, dll.',
                'icon' => 'heroicon-o-building-storefront',
                'url' => $this->url(VendorResource::class, 'create'),
            ],
            [
                'label' => 'Buat Undangan Digital Klien',
                'hint' => 'Undangan online + RSVP',
                'icon' => 'heroicon-o-envelope-open',
                'url' => $this->url(InvitationResource::class, 'create'),
            ],
            [
                'label' => 'Pengaturan WhatsApp & Website',
                'hint' => 'Nomor WA, teks tombol, Instagram',
                'icon' => 'heroicon-o-cog-6-tooth',
                'url' => $settingUrl,
                'plus' => false,
            ],
        ];

        return [
            'actions' => array_values(array_filter($actions, fn (array $action) => filled($action['url']))),
        ];
    }

    /** URL resource yang aman: null bila resource/halaman tidak ada atau user tidak berhak. */
    protected function url(string $resource, string $page, array $parameters = []): ?string
    {
        try {
            if (! class_exists($resource) || ! array_key_exists($page, $resource::getPages())) {
                return null;
            }

            if ($page === 'create' && ! $resource::canCreate()) {
                return null;
            }

            return $resource::getUrl($page, $parameters);
        } catch (Throwable) {
            return null;
        }
    }
}
