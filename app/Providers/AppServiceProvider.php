<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('admin-panel', fn ($user) => $user->isAdmin());

        Gate::define('things.viewAll', fn ($user) => $user->isAdmin());
        Gate::define('things.user', fn ($user) => ! $user->isAdmin());
        Gate::define('places.manage', fn ($user) => $user->isAdmin());

    }
}
