<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalBusinessHubRecord;
use App\Models\ProfessionalBusinessHubParty;
use App\Models\ProfessionalBusinessHubCash;
use App\Models\ProfessionalBusinessHubCrew;
use App\Models\ProfessionalBusinessHubSupply;
use App\Models\ProfessionalBusinessHubDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Business Hub', (string) ProfessionalBusinessHubRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Business Hub', (string) ProfessionalBusinessHubParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live party rows')->color('primary'),            Stat::make('Money · Driftfield', (string) ProfessionalBusinessHubCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Busan', (string) ProfessionalBusinessHubCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Business Hub', (string) ProfessionalBusinessHubSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Driftfield', (string) ProfessionalBusinessHubDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'KRW') . ' · live diary rows')->color('primary'),
        ];
    }
}
