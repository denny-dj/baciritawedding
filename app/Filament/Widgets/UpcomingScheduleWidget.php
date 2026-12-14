<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ScheduleResource;
use App\Support\AdminDashboard;
use Filament\Widgets\Widget;
use Illuminate\Support\Carbon;
use Throwable;

/**
 * Dashboard blok C — Jadwal acara 30 hari ke depan + indikator kuota harian (maks. 2 slot/hari).
 */
class UpcomingScheduleWidget extends Widget
{
    protected static string $view = 'filament.widgets.upcoming-schedule';

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected int | string | array $columnSpan = ['default' => 'full', 'lg' => 2];

    public const DAYS = 30;

    protected function getViewData(): array
    {
        $start = Carbon::today();
        $end = $start->copy()->addDays(self::DAYS - 1);
        $max = AdminDashboard::maxSlots();

        try {
            $quota = AdminDashboard::quotaBetween($start, $end);
        } catch (Throwable) {
            $quota = [];
        }

        $days = [];
        for ($date = $start->copy(); $date->lte($end); $date->addDay()) {
            $key = $date->toDateString();
            $count = $quota[$key]['count'] ?? 0;

            $days[] = [
                'date' => $key,
                'day' => $date->format('j'),
                'weekday' => $date->locale('id')->translatedFormat('D'),
                'full_label' => $date->locale('id')->translatedFormat('l, d F Y'),
                'is_weekend' => $date->isWeekend(),
                'count' => $count,
                'state' => $count >= $max ? 'full' : ($count > 0 ? 'partial' : 'empty'),
                'label' => AdminDashboard::quotaLabel($count),
                'names' => $quota[$key]['names'] ?? [],
                'blocked' => $quota[$key]['blocked'] ?? false,
            ];
        }

        $filled = array_values(array_filter($days, fn ($d) => $d['count'] > 0));

        $calendarUrl = null;
        try {
            $calendarUrl = ScheduleResource::getUrl('index');
        } catch (Throwable) {
            // resource/route tidak tersedia
        }

        return [
            'days' => $days,
            'filled' => $filled,
            'max' => $max,
            'rangeLabel' => $start->locale('id')->translatedFormat('d M') . ' – ' . $end->locale('id')->translatedFormat('d M Y'),
            'fullCount' => count(array_filter($days, fn ($d) => $d['state'] === 'full')),
            'calendarUrl' => $calendarUrl,
        ];
    }
}
