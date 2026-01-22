<?php

namespace App\Providers;

use App\Models\Place;
use App\Policies\PlacePolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Place::class => PlacePolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}
