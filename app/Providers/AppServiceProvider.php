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
        // Gate можно оставить для меню / things (если тебе это нужно)
        Gate::define('admin-panel', fn ($user) => $user->isAdmin());

        Gate::define('things.viewAll', fn ($user) => $user->isAdmin());
        Gate::define('things.user', fn ($user) => ! $user->isAdmin());

        // ВНИМАНИЕ: places.manage удалили — места теперь через Policy
    }
}
