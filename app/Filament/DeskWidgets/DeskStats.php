<?php

namespace App\Filament\DeskWidgets;

use App\Models\FarmExpenseTrackerRecord;
use App\Models\FarmExpenseTrackerParty;
use App\Models\FarmExpenseTrackerCash;
use App\Models\FarmExpenseTrackerCrew;
use App\Models\FarmExpenseTrackerSupply;
use App\Models\FarmExpenseTrackerDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Farm Expense Tracker', (string) FarmExpenseTrackerRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Farm Expense Tracker', (string) FarmExpenseTrackerParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenpost', (string) FarmExpenseTrackerCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Manila', (string) FarmExpenseTrackerCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Farm Expense Tracker', (string) FarmExpenseTrackerSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenpost', (string) FarmExpenseTrackerDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PHP') . ' · live diary rows')->color('primary'),
        ];
    }
}
