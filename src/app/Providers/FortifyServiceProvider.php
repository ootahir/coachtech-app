<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class FortifyServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        if (! class_exists(\Laravel\Fortify\Fortify::class)) {
            return;
        }

        \Laravel\Fortify\Fortify::loginView(function () {
            return view('login.index');
        });

        \Laravel\Fortify\Fortify::registerView(function () {
            return view('register.index');
        });
    }
}