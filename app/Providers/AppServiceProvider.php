<?php

namespace App\Providers;

use App\Policies\HotelPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Gate::define('operar', [HotelPolicy::class, 'operar']);
        Gate::define('administrar', [HotelPolicy::class, 'administrar']);
    }
}
