<?php

namespace App\Filament\DeskWidgets;

use App\Models\RetailQuoteGeneratorRecord;
use App\Models\RetailQuoteGeneratorParty;
use App\Models\RetailQuoteGeneratorCash;
use App\Models\RetailQuoteGeneratorCrew;
use App\Models\RetailQuoteGeneratorSupply;
use App\Models\RetailQuoteGeneratorDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Retail Quote Generator', (string) RetailQuoteGeneratorRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Retail Quote Generator', (string) RetailQuoteGeneratorParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live party rows')->color('primary'),            Stat::make('Money · Mapleworks', (string) RetailQuoteGeneratorCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · London', (string) RetailQuoteGeneratorCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Retail Quote Generator', (string) RetailQuoteGeneratorSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Mapleworks', (string) RetailQuoteGeneratorDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'GBP') . ' · live diary rows')->color('primary'),
        ];
    }
}
