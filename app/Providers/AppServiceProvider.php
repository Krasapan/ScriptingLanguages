<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Глобальне правило: адміністратор може все
        Gate::before(function ($user, string $ability) {
            return $user->hasRole('admin') ? true : null; // Важливо повертати null, а не false!
        });
    }
}
