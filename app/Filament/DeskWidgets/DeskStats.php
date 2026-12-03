<?php

namespace App\Filament\DeskWidgets;

use App\Models\DeliveryRoutePlannerOpsRecord;
use App\Models\DeliveryRoutePlannerOpsParty;
use App\Models\DeliveryRoutePlannerOpsCash;
use App\Models\DeliveryRoutePlannerOpsCrew;
use App\Models\DeliveryRoutePlannerOpsSupply;
use App\Models\DeliveryRoutePlannerOpsDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Delivery Route Planner', (string) DeliveryRoutePlannerOpsRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Delivery Route Planner', (string) DeliveryRoutePlannerOpsParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live party rows')->color('primary'),            Stat::make('Money · Lumenline', (string) DeliveryRoutePlannerOpsCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Penang', (string) DeliveryRoutePlannerOpsCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Delivery Route Planner', (string) DeliveryRoutePlannerOpsSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lumenline', (string) DeliveryRoutePlannerOpsDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'MYR') . ' · live diary rows')->color('primary'),
        ];
    }
}
