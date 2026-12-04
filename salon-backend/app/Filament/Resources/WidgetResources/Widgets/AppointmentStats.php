<?php

namespace App\Filament\Resources\YesResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
// use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;
use App\Models\Appointment;
class AppointmentStats extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Total Appointments', Appointment::count())
                ->description('All appointments')
                ->icon('heroicon-o-calendar')
                ->color('primary'),

            // Optional: Add breakdown by status
            Card::make('Pending Appointments', Appointment::where('status', 'pending')->count())
                ->icon('heroicon-o-clock')
                ->color('warning'),
                
            Card::make('Confirmed Appointments', Appointment::where('status', 'confirmed')->count())
                ->icon('heroicon-o-check-circle')
                ->color('success'),
                
            Card::make('Completed Appointments', Appointment::where('status', 'completed')->count())
                ->icon('heroicon-o-check')
                ->color('gray'),
        ];
    }

}
