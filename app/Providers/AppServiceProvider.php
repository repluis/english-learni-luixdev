<?php

namespace App\Providers;

use BeginnerLevel\Infrastructure\Providers\BeginnerLevelServiceProvider;
use Words\Infrastructure\Providers\WordsServiceProvider;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * All of the container bindings that should be registered.
     *
     * @var array
     */
    public $bindings = [
        //
    ];

    /**
     * All of the container singletons that should be registered.
     *
     * @var array
     */
    public $singletons = [
        //
    ];

    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->register(BeginnerLevelServiceProvider::class);
        $this->app->register(WordsServiceProvider::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
