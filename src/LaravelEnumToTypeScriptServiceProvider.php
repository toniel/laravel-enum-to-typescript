<?php

namespace Toniel\LaravelEnumToTypeScript;

use Illuminate\Support\ServiceProvider;
use Toniel\LaravelEnumToTypeScript\Console\Commands\EnumsToTypeScriptCommand;

class LaravelEnumToTypeScriptServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/enum-to-typescript.php' => config_path('enum-to-typescript.php'),
            ], 'config');

            $this->commands([
                EnumsToTypeScriptCommand::class,
            ]);
        }
    }

    /**
     * Register the application services.
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/enum-to-typescript.php', 'enum-to-typescript'
        );
    }
}
