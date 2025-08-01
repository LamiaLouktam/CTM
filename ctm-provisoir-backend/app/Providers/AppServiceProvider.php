<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Models\{Delivery, Customer, Driver, Vehicle, Product};
use App\Observers\{DeliveryObserver, DeliverycolumnObserver, CustomerObserver, DriverObserver, VehicleObserver, ProductObserver};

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
        Delivery::observe(DeliveryObserver::class);
        Delivery::observe(DeliverycolumnObserver::class);
        Customer::observe(CustomerObserver::class);
        Driver::observe(DriverObserver::class);
        Vehicle::observe(VehicleObserver::class);
        Product::observe(ProductObserver::class);


    }
}
