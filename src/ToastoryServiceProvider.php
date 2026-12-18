<?php

declare(strict_types=1);

namespace TAShanto\Toastory;

use Illuminate\Support\ServiceProvider;

final class ToastoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Toastory::class, fn ($app) => new Toastory($app->make('session.store')));
    }

    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'toastory');
        $this->publishes([
            __DIR__.'/../resources/assets' => public_path('vendor/toastory'),
        ], 'toastory-assets');
    }
}
