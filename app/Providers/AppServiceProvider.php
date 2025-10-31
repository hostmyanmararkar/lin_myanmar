<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;

use App\Categories;
use Request;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);

        $categories = Categories::all();
        $property_types = ["Apartment", "Condo", "House", "ShareHouse", "Land", "Office", "ShareOffice", "Shop", "Hotel", "Industry", "IndustryZone", "Others"];
        View::share(['categories' => $categories, 'property_types' => $property_types]);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }
}
