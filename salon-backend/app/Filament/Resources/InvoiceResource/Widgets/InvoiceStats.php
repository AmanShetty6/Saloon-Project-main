<?php

namespace App\Filament\Resources\InvoiceResource\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Invoice;

class InvoiceStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalIncome = Invoice::sum('total_amount');
        $invoiceCount = Invoice::count();
        $currentMonthIncome = Invoice::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        return [
            Stat::make('Total Income', '₹' . number_format($totalIncome, 2))
                ->description('All-time earnings from invoices')
                ->icon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('Total Invoices', $invoiceCount)
                ->description('Total invoices created')
                ->icon('heroicon-o-document')
                ->color('primary'),

            Stat::make('This Month Income', '₹' . number_format($currentMonthIncome, 2))
                ->description(now()->format('M Y'))
                ->icon('heroicon-o-calendar')
                ->color('info'),
        ];
    }
}
