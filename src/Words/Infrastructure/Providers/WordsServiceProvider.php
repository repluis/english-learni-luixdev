<?php

declare(strict_types=1);

namespace Words\Infrastructure\Providers;

use Words\Application\Services\WordService;
use Words\Application\UseCases\CreateWordUseCase;
use Words\Application\UseCases\DeactivateWordUseCase;
use Words\Application\UseCases\GetAllCategoriesUseCase;
use Words\Application\UseCases\GetWordsByCategoryUseCase;
use Words\Domain\Repositories\WordRepositoryInterface;
use Words\Infrastructure\Repositories\EloquentWordRepository;
use Illuminate\Support\ServiceProvider;

/**
 * WordsServiceProvider
 * Service provider for registering Words module services
 */
class WordsServiceProvider extends ServiceProvider
{
    /**
     * Register services
     */
    public function register(): void
    {
        // Bind Repository
        $this->app->singleton(
            WordRepositoryInterface::class,
            EloquentWordRepository::class
        );

        // Register Use Cases
        $this->app->singleton(
            GetWordsByCategoryUseCase::class,
            fn($app) => new GetWordsByCategoryUseCase(
                $app->make(WordRepositoryInterface::class)
            )
        );

        $this->app->singleton(
            GetAllCategoriesUseCase::class,
            fn($app) => new GetAllCategoriesUseCase(
                $app->make(WordRepositoryInterface::class)
            )
        );

        $this->app->singleton(
            CreateWordUseCase::class,
            fn($app) => new CreateWordUseCase(
                $app->make(WordRepositoryInterface::class)
            )
        );

        $this->app->singleton(
            DeactivateWordUseCase::class,
            fn($app) => new DeactivateWordUseCase(
                $app->make(WordRepositoryInterface::class)
            )
        );

        // Register Service
        $this->app->singleton(
            WordService::class,
            fn($app) => new WordService(
                $app->make(GetWordsByCategoryUseCase::class),
                $app->make(GetAllCategoriesUseCase::class),
                $app->make(CreateWordUseCase::class),
                $app->make(DeactivateWordUseCase::class),
                $app->make(WordRepositoryInterface::class)
            )
        );
    }

    /**
     * Bootstrap services
     */
    public function boot(): void
    {
        // Routes are loaded from routes/api.php
    }
}

