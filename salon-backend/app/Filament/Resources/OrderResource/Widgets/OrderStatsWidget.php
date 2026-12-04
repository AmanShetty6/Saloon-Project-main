<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Payment;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class OrderStatsWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Orders', Order::count())
                ->icon('heroicon-o-shopping-bag')
                ->color('primary'),
                
            Card::make("Today's Orders", Order::whereDate('created_at', today())->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
                
            Card::make('Pending Orders', Order::where('status', 'pending')->count())
                ->icon('heroicon-o-exclamation-circle')
                ->color('danger'),
                
            Card::make('Total Revenue', Payment::where('status', 'paid')->sum('amount'))
                ->icon('heroicon-o-currency-rupee')
                ->color('success')
        ];
    }
}