<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Payment;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\LineChartWidget;

class OrderTrendsWidget extends LineChartWidget
{
    protected static ?string $heading = 'Monthly Order Trends';

    protected function getData(): array
    {
        $orderData = Trend::model(Order::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->count();

        $paymentData = Trend::model(Payment::class)
            ->between(
                start: now()->startOfYear(),
                end: now()->endOfYear(),
            )
            ->perMonth()
            ->sum('amount');

        return [
            'datasets' => [
                [
                    'label' => 'Orders',
                    'data' => $orderData->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#3b82f6',
                ],
                [
                    'label' => 'Payments (₹)',
                    'data' => $paymentData->map(fn (TrendValue $value) => $value->aggregate),
                    'borderColor' => '#10b981',
                ],
            ],
            'labels' => $orderData->map(fn (TrendValue $value) => $value->date),
        ];
    }
}