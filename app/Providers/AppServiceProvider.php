<?php

namespace App\Providers;

use App\Models\Product;
use App\Models\Setting;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.admin', function ($view): void {
            $threshold = (int) Setting::get('inventory.low_stock_threshold', config('inventory.low_stock_threshold'));

            $view->with(
                'lowStockAlertCount',
                Product::active()->where('stock_quantity', '<=', $threshold)->count(),
            );
        });
    }
}
