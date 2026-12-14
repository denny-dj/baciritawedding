<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\DashboardStatsOverview;
use App\Filament\Widgets\FollowUpQueueWidget;
use App\Filament\Widgets\QuickActionsWidget;
use App\Filament\Widgets\UpcomingScheduleWidget;
use Filament\Pages\Dashboard as BaseDashboard;

/**
 * Dashboard admin (/admin) — 4 blok operasional dari atas ke bawah:
 *   A. Ringkasan (4 kartu)
 *   B. Antrean Follow-Up Klien + download CSV
 *   C. Jadwal 30 hari & kuota harian  |  D. Pintasan aksi cepat
 */
class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'Dashboard';

    protected static ?string $navigationLabel = 'Dashboard';

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    public function getWidgets(): array
    {
        return [
            DashboardStatsOverview::class,
            FollowUpQueueWidget::class,
            UpcomingScheduleWidget::class,
            QuickActionsWidget::class,
        ];
    }

    public function getColumns(): int | string | array
    {
        return ['default' => 1, 'lg' => 3];
    }

    public function getSubheading(): ?string
    {
        return 'Ringkasan operasional Bacirita Wedding — ' . now()->locale('id')->translatedFormat('l, d F Y');
    }
}
