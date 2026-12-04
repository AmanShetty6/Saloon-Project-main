<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Team;
use App\Observers\AppointmentObserver;
use App\Observers\ProductObserver;
use App\Observers\TeamObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        OrderItem::observe(\App\Observers\OrderItemObserver::class);
        Appointment::observe(AppointmentObserver::class);
        Product::observe(ProductObserver::class);
        Team::observe(TeamObserver::class);
    }
}
