<?php

namespace App\Providers;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\Product;
use App\Models\User;
use App\Models\Order;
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
    Relation::morphMap([
        'product' => Product::class,
        'user' => User::class,
        'order' => Order::class,
    ]);
}
}
