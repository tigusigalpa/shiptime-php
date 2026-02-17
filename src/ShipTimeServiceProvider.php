<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime;

use Illuminate\Support\ServiceProvider;

/**
 * Laravel Service Provider for ShipTime
 */
class ShipTimeServiceProvider extends ServiceProvider
{
    /**
     * Register services
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/shiptime.php', 'shiptime');

        $this->app->singleton(ShipTime::class, function ($app) {
            $config = $app['config']['shiptime'];

            return new ShipTime(
                apiKey: $config['api_key'],
                apiSecret: $config['api_secret'],
                baseUrl: $config['base_url']
            );
        });

        $this->app->alias(ShipTime::class, 'shiptime');
    }

    /**
     * Bootstrap services
     *
     * @return void
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/shiptime.php' => config_path('shiptime.php'),
            ], 'shiptime-config');
        }
    }

    /**
     * Get the services provided by the provider
     *
     * @return array<string>
     */
    public function provides(): array
    {
        return [ShipTime::class, 'shiptime'];
    }
}
