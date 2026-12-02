<?php

namespace App\Filament\DeskWidgets;

use App\Models\HrPulse;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('HR', (string) HrPulse::query()->count())
                ->description('Hrpulse records')
                ->color('primary'),
        ];
    }
}
