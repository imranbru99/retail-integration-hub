<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailIntegrationHubRecord;
use App\Models\RetailIntegrationHubParty;
use App\Models\RetailIntegrationHubCash;
use App\Models\RetailIntegrationHubCrew;
use App\Models\RetailIntegrationHubSupply;
use App\Models\RetailIntegrationHubDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Integration Hub', (string) RetailIntegrationHubRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Integration Hub', (string) RetailIntegrationHubParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live party rows')->color('primary'),            Stat::make('Money · Beaconworks', (string) RetailIntegrationHubCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Accra', (string) RetailIntegrationHubCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Integration Hub', (string) RetailIntegrationHubSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Beaconworks', (string) RetailIntegrationHubDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GHS') . ' · live diary rows')->color('primary'),
        ];
    }
}
