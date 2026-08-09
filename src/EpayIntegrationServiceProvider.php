<?php

namespace Delickate\EpayIntegration;

use Illuminate\Support\ServiceProvider;

class EpayIntegrationServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/epay.php',
            'epay'
        );
    }

    public function boot()
    {
        $this->publishes([
            __DIR__.'/Module/EPay' => base_path('Modules/EPay'),
        ], 'epay-integration');

        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\InstallEpayModule::class,
            ]);
        }

        $this->publishes([
            __DIR__.'/../config/epay.php' => config_path('epay.php'),
        ], 'epay-config');

        $this->publishes([
            __DIR__.'/../database/migrations' => database_path('migrations'),
        ], 'epay-migrations');


        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\InstallEpayModule::class,
            ]);
        }

        $this->publishes([
            __DIR__.'/../config/epay.php' => config_path('epay.php'),
        ], 'epay-config');

        // $this->publishes([
        //     __DIR__.'/../database/migrations' => database_path('migrations'),
        // ], 'epay-migrations');

        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->loadViewsFrom(
            __DIR__.'/../resources/views',
            'epay'
        );


        $this->loadMigrationsFrom(
            __DIR__.'/../database/migrations'
        );
    }
}