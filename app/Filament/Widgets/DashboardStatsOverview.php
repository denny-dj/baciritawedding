<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Vendor;
use App\Support\AdminDashboard;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Throwable;

/**
 * Dashboard blok A — 4 kartu ringkasan operasional.
 */
class DashboardStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = 'full';

    protected function getColumns(): int
    {
        return 4;
    }

    protected function getStats(): array
    {
        return [
            $this->followUpStat(),
            $this->confirmedThisMonthStat(),
            $this->weekendQuotaStat(),
            $this->catalogueStat(),
        ];
    }

    /** Kartu 1 — Permintaan baru & soft-hold aktif. */
    protected function followUpStat(): Stat
    {
        try {
            $new = Inquiry::query()->where('status', 'new')->count();
            $holds = AdminDashboard::whereHoldActive(Inquiry::query())->count();
            $urgent = AdminDashboard::hasColumn('inquiries', 'hold_expires_at')
                ? Inquiry::query()
                    ->where('status', 'soft_hold')
                    ->whereBetween('hold_expires_at', [now(), now()->addHours(24)])
                    ->count()
                : 0;
        } catch (Throwable) {
            $new = $holds = $urgent = 0;
        }

        return Stat::make('Permintaan Baru & Soft-Hold', $new + $holds)
            ->description($urgent > 0
                ? "⚠ {$urgent} soft-hold habis < 24 jam — segera follow-up"
                : "{$new} baru · {$holds} soft-hold aktif")
            ->descriptionIcon($urgent > 0 ? 'heroicon-m-exclamation-triangle' : 'heroicon-m-inbox-arrow-down')
            ->color($urgent > 0 ? 'danger' : 'primary');
    }

    /** Kartu 2 — Acara terkonfirmasi yang jatuh di bulan berjalan. */
    protected function confirmedThisMonthStat(): Stat
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        try {
            $count = Inquiry::query()
                ->where('status', 'confirmed')
                ->where('preferred_date', '>=', $start->toDateString())
                ->where('preferred_date', '<=', $end->toDateString())
                ->count();
        } catch (Throwable) {
            $count = 0;
        }

        return Stat::make('Acara Terkonfirmasi', $count)
            ->description('Bulan ' . $start->locale('id')->translatedFormat('F Y'))
            ->descriptionIcon('heroicon-m-check-badge')
            ->color('primary');
    }

    /** Kartu 3 — Kuota Sabtu & Minggu terdekat (maks. 2 klien/hari). */
    protected function weekendQuotaStat(): Stat
    {
        $today = Carbon::today();
        $saturday = $today->isSaturday() ? $today->copy() : $today->copy()->next('Saturday');
        $sunday = $today->isSunday() ? $today->copy() : $saturday->copy()->addDay();
        $days = collect([$saturday, $sunday])->sortBy(fn (Carbon $d) => $d->timestamp)->values();

        try {
            $quota = AdminDashboard::quotaBetween($days->first(), $days->last());
        } catch (Throwable) {
            $quota = [];
        }

        $max = AdminDashboard::maxSlots();
        $parts = [];
        $full = 0;

        foreach ($days as $day) {
            $count = $quota[$day->toDateString()]['count'] ?? 0;
            $full += $count >= $max ? 1 : 0;
            $parts[] = $day->locale('id')->translatedFormat('l j M') . ': ' . AdminDashboard::quotaLabel($count);
        }

        $value = $full === 0 ? 'Tersedia' : ($full === $days->count() ? 'Penuh' : 'Sebagian Penuh');

        return Stat::make('Kuota Akhir Pekan Terdekat', $value)
            ->description(implode(' • ', $parts))
            ->descriptionIcon('heroicon-m-calendar-days')
            ->color($full === $days->count() ? 'danger' : ($full > 0 ? 'warning' : 'primary'));
    }

    /** Kartu 4 — Total vendor aktif & portofolio tayang. */
    protected function catalogueStat(): Stat
    {
        $vendors = $this->activeCount(Vendor::query(), 'vendors', ['is_active', 'is_published']);
        $portfolios = $this->activeCount(Portfolio::query(), 'portfolios', ['is_published', 'is_active']);

        return Stat::make('Vendor & Portofolio Aktif', $vendors + $portfolios)
            ->description("{$vendors} vendor rekanan · {$portfolios} cerita pasangan")
            ->descriptionIcon('heroicon-m-building-storefront')
            ->color('primary');
    }

    protected function activeCount(Builder $query, string $table, array $flags): int
    {
        if (! AdminDashboard::hasTable($table)) {
            return 0;
        }

        foreach ($flags as $flag) {
            if (AdminDashboard::hasColumn($table, $flag)) {
                $query->where($flag, true);
                break;
            }
        }

        try {
            return $query->count();
        } catch (Throwable) {
            return 0;
        }
    }
}
