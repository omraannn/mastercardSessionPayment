<?php

namespace Omraannn\Mpgs;

use Illuminate\Support\ServiceProvider;

class MpgsServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // publish config
        $this->publishes([
            __DIR__.'/../config/mpgs.php' => config_path('mpgs.php'),
        ], 'config');
    }

    public function register()
    {
        $this->mergeConfigFrom(__DIR__.'/../config/mpgs.php', 'mpgs');

        // bind merchant and core objects in container
        $this->app->singleton(Merchant::class, function ($app) {
            return new Merchant($app['config']->get('mpgs'));
        });

        $this->app->singleton(TransactionHandler::class, function ($app) {
            return new TransactionHandler($app[Merchant::class]);
        });

        $this->app->singleton(RequestParser::class, function ($app) {
            return new RequestParser($app[Merchant::class]);
        });

        $this->app->singleton(ResponseParser::class, function ($app) {
            return new ResponseParser($app[Merchant::class]);
        });

        $this->app->singleton(Gateway::class, function ($app) {
            return new Gateway(
                $app[Merchant::class],
                $app[TransactionHandler::class],
                $app[RequestParser::class],
                $app[ResponseParser::class]
            );
        });

        // alias for facade
        $this->app->alias(Gateway::class, 'mpgs');
    }
}
