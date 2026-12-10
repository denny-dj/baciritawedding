<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Schedule;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ReservationStats extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $newInquiries = Inquiry::where('status', 'new')->count();

        $activeHolds = Inquiry::where('status', 'soft_hold')
            ->where(fn ($q) => $q->whereNull('hold_expires_at')->orWhere('hold_expires_at', '>', now()))
            ->count();

        $expiredHolds = Inquiry::where('status', 'soft_hold')
            ->where('hold_expires_at', '<=', now())
            ->count();

        $bookedUpcoming = Schedule::upcoming()->where('status', 'booked')->count();

        return [
            Stat::make('Inquiry Baru', $newInquiries)
                ->description('Belum ditindaklanjuti')
                ->color($newInquiries > 0 ? 'warning' : 'success')
                ->icon('heroicon-o-inbox-arrow-down'),

            Stat::make('Soft-Hold Aktif', $activeHolds)
                ->description($expiredHolds > 0 ? "{$expiredHolds} hold kedaluwarsa — perlu dirilis" : 'Tidak ada hold kedaluwarsa')
                ->color($expiredHolds > 0 ? 'danger' : 'primary')
                ->icon('heroicon-o-lock-closed'),

            Stat::make('Tanggal Booked (mendatang)', $bookedUpcoming)
                ->description('Dari kalender jadwal')
                ->color('success')
                ->icon('heroicon-o-calendar-days'),
        ];
    }
}
