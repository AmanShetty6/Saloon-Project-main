<?php

namespace App\Filament\Widgets;

use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class PaymentStatsWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Payments', Payment::count())
                ->icon('heroicon-o-credit-card')
                ->color('primary'),
                
            Card::make('Successful Payments', Payment::where('status', 'paid')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
                
            Card::make('Failed Payments', Payment::where('status', 'failed')->count())
                ->icon('heroicon-o-x-circle')
                ->color('danger'),
                
            Card::make('Average Order Value', Payment::avg('amount'))
                ->icon('heroicon-o-scale')
                ->color('warning')
                
        ];
    }
}