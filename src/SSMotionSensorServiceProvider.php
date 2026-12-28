<?php

namespace Tchoblond59\SSMotionSensor;

use Illuminate\Support\ServiceProvider;

class SSMotionSensorServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadRoutesFrom(__DIR__.'/routes.php');

    }

    public function register(): void
    {
        $this->app->tag(SSMotionSensorPlugin::class, \LaraHome\Contracts\Plugins\PluginInterface::class);
    }
}
