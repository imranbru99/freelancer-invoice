<?php

namespace App\Filament\DeskWidgets;

use App\Models\FreelancerInvoiceRecord;
use App\Models\FreelancerInvoiceParty;
use App\Models\FreelancerInvoiceCash;
use App\Models\FreelancerInvoiceCrew;
use App\Models\FreelancerInvoiceSupply;
use App\Models\FreelancerInvoiceDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Freelancer Invoice', (string) FreelancerInvoiceRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Freelancer Invoice', (string) FreelancerInvoiceParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowgate', (string) FreelancerInvoiceCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Austin', (string) FreelancerInvoiceCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Freelancer Invoice', (string) FreelancerInvoiceSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowgate', (string) FreelancerInvoiceDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'USD') . ' · live diary rows')->color('primary'),
        ];
    }
}
