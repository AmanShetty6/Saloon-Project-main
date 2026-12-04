<?php

namespace App\Filament\Resources\CustomerResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Customer;

class CustomerStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Customers', Customer::count())
                ->description('All registered customers')
                ->icon('heroicon-o-user-group')
                ->color('primary')
                ->chart([7, 2, 5, 8, 3, 10, 4]) // Example trend data
                ->chartColor('primary'),

            Stat::make('New Customers (30 Days)', Customer::where('created_at', '>=', now()->subDays(30))->count())
                ->description('Recent signups')
                ->icon('heroicon-o-arrow-trending-up')
                ->color('success')
                ->chart([2, 3, 5, 7, 9, 11, 13]) // Example growth trend
                ->chartColor('success'),

            // Stat::make('Most Common Source', Customer::selectRaw('registration_source, count(*) as total')
            //         ->groupBy('registration_source')
            //         ->orderByDesc('total')
            //         ->value('registration_source') ?? 'N/A')
            //     ->description('Top registration channel')
            //     ->icon('heroicon-o-megaphone')
            //     ->color('info'),
        ];

    }
}
