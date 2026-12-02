<?php

namespace App\Filament\DeskWidgets;

use App\Models\Subscription;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Subs', (string) Subscription::query()->count())
                ->description('Sublist records')
                ->color('primary'),
        ];
    }
}
