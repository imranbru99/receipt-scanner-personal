<?php

namespace App\Filament\DeskWidgets;

use App\Models\ReceiptSlip;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Slips', (string) ReceiptSlip::query()->count())
                ->description('Slipkeep records')
                ->color('primary'),
        ];
    }
}
