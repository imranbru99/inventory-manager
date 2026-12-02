<?php

namespace App\Filament\DeskWidgets;

use App\Models\StockItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Stock', (string) StockItem::query()->count())
                ->description('Stockdesk records')
                ->color('primary'),
        ];
    }
}
