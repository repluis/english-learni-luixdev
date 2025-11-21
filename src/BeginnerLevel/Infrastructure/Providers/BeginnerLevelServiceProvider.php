<?php

declare(strict_types=1);

namespace BeginnerLevel\Infrastructure\Providers;

use BeginnerLevel\Application\Services\VowelService;
use BeginnerLevel\Application\UseCases\GetRandomVowelUseCase;
use BeginnerLevel\Application\UseCases\GetVowelsByDifficultyUseCase;
use BeginnerLevel\Domain\Repositories\VowelRepositoryInterface;
use BeginnerLevel\Infrastructure\Repositories\EloquentVowelRepository;
use Illuminate\Support\ServiceProvider;

/**
 * BeginnerLevelServiceProvider
 *
 * Service provider for registering BeginnerLevel module services.
 * This provider is responsible for binding all dependencies.
 */
class BeginnerLevelServiceProvider extends ServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        // Bind Repository Interface to Implementation
        $this->app->singleton(
            VowelRepositoryInterface::class,
            EloquentVowelRepository::class
        );

        // Register Use Cases
        $this->app->singleton(
            GetVowelsByDifficultyUseCase::class,
            function ($app) {
                return new GetVowelsByDifficultyUseCase(
                    $app->make(VowelRepositoryInterface::class)
                );
            }
        );

        $this->app->singleton(
            GetRandomVowelUseCase::class,
            function ($app) {
                return new GetRandomVowelUseCase(
                    $app->make(VowelRepositoryInterface::class)
                );
            }
        );

        // Register Application Service
        $this->app->singleton(
            VowelService::class,
            function ($app) {
                return new VowelService(
                    $app->make(GetVowelsByDifficultyUseCase::class),
                    $app->make(GetRandomVowelUseCase::class)
                );
            }
        );
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        // Routes are loaded directly from routes/api.php
    }
}

