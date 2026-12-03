<?php

namespace App\Filament\DeskWidgets;

use App\Models\DrivingSchoolOpsRecord;
use App\Models\DrivingSchoolOpsParty;
use App\Models\DrivingSchoolOpsCash;
use App\Models\DrivingSchoolOpsCrew;
use App\Models\DrivingSchoolOpsSupply;
use App\Models\DrivingSchoolOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Driving School', (string) DrivingSchoolOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Driving School', (string) DrivingSchoolOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live party rows')->color('primary'),            Stat::make('Money · Stonehall', (string) DrivingSchoolOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Addis Ababa', (string) DrivingSchoolOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Driving School', (string) DrivingSchoolOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Stonehall', (string) DrivingSchoolOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'ETB') . ' · live diary rows')->color('primary'),
        ];
    }
}
