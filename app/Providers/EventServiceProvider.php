<?php

namespace App\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        Login::class => [
            \App\Listeners\LogLoginActivity::class,
        ],
        Logout::class => [
            \App\Listeners\LogLogoutActivity::class,
        ],
        'App\Events\UserVisitedPage' => [
            'App\Listeners\LogPageVisit',
        ],
    ];

    public function boot()
    {
        parent::boot();
    }
}