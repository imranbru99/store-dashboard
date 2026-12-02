<?php

namespace App\Filament\DeskWidgets;

use App\Models\StoreDashboardRecord;
use App\Models\StoreDashboardParty;
use App\Models\StoreDashboardCash;
use App\Models\StoreDashboardCrew;
use App\Models\StoreDashboardSupply;
use App\Models\StoreDashboardDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Store Dashboard', (string) StoreDashboardRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Store Dashboard', (string) StoreDashboardParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live party rows')->color('primary'),            Stat::make('Money · Fieldlane', (string) StoreDashboardCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Mexico City', (string) StoreDashboardCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Store Dashboard', (string) StoreDashboardSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Fieldlane', (string) StoreDashboardDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MXN') . ' · live diary rows')->color('primary'),
        ];
    }
}
